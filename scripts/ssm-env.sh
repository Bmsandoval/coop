#!/bin/sh
# Load runtime config from AWS SSM Parameter Store into the process environment.
# Intended for ECS Fargate (task IAM role) or local dev (AWS profile / SSO).
#
# No .env file is written on the server — values are exported for the current
# process only (typically sourced from docker-entrypoint.sh before php/apache).
#
# Controls (all optional except prefix when load is enabled):
#   HUB_SSM_LOAD=1|true     — skip entirely when unset (local `make serve`)
#   HUB_SSM_PREFIX          — e.g. /hub-prod  (matches terraform local.ssm_prefix)
#   HUB_SSM_SERVICE         — prototype key, e.g. timelord (db/* + per-service app_key)
#   AWS_REGION              — defaults to us-east-1
#   HUB_SSM_QUIET=1         — suppress "set X from SSM" lines
#
# Existing environment variables are never overwritten (ECS task secrets block wins).

set -e

case "${HUB_SSM_LOAD:-}" in
  1|true|TRUE|yes|YES) ;;
  *) exit 0 ;;
esac

PREFIX="${HUB_SSM_PREFIX:-}"
if [ -z "$PREFIX" ]; then
  echo "ssm-env: HUB_SSM_PREFIX is required when HUB_SSM_LOAD is set" >&2
  exit 1
fi
PREFIX="${PREFIX%/}"

REGION="${AWS_REGION:-us-east-1}"
SERVICE="${HUB_SSM_SERVICE:-}"

if ! command -v aws >/dev/null 2>&1; then
  echo "ssm-env: aws CLI not found — install awscli in the image or disable HUB_SSM_LOAD" >&2
  exit 1
fi

log() {
  [ "${HUB_SSM_QUIET:-}" = "1" ] && return 0
  echo "ssm-env: $*"
}

get_param() {
  aws ssm get-parameter \
    --region "$REGION" \
    --name "$1" \
    --with-decryption \
    --query 'Parameter.Value' \
    --output text 2>/dev/null
}

set_if_empty() {
  var="$1"
  val="$2"
  # shellcheck disable=SC2154
  eval "current=\${$var:-}"
  if [ -n "$current" ]; then
    return 0
  fi
  if [ -z "$val" ] || [ "$val" = "None" ]; then
    return 0
  fi
  export "$var=$val"
  log "set $var"
}

# --- Shared Cognito (foundation) ---
set_if_empty COGNITO_USER_POOL_ID "$(get_param "$PREFIX/cognito_user_pool_id")"
set_if_empty COGNITO_APP_CLIENT_ID "$(get_param "$PREFIX/cognito_user_pool_client_id")"
set_if_empty COGNITO_APP_CLIENT_SECRET "$(get_param "$PREFIX/cognito_app_client_secret")"
set_if_empty COGNITO_DOMAIN "$(get_param "$PREFIX/cognito_domain")"
set_if_empty COGNITO_ISSUER "$(get_param "$PREFIX/cognito_issuer_url")"

# --- Per-service Laravel / PHP ---
if [ -n "$SERVICE" ]; then
  # savor legacy path: /{prefix}/app_key — others: /{prefix}/{service}/app_key
  app_key_path="$PREFIX/$SERVICE/app_key"
  if [ "$SERVICE" = "savor" ]; then
    app_key_path="$PREFIX/app_key"
  fi
  set_if_empty APP_KEY "$(get_param "$app_key_path")"

  set_if_empty DB_HOST "$(get_param "$PREFIX/db/$SERVICE/host")"
  set_if_empty DB_DATABASE "$(get_param "$PREFIX/db/$SERVICE/database")"
  set_if_empty DB_USERNAME "$(get_param "$PREFIX/db/$SERVICE/username")"
  set_if_empty DB_PASSWORD "$(get_param "$PREFIX/db/$SERVICE/password")"

  set_if_empty JWT_SECRET "$(get_param "$PREFIX/$SERVICE/jwt_secret")"
  set_if_empty ADMIN_PASSWORD "$(get_param "$PREFIX/$SERVICE/admin_password")"
fi

# --- Mantle / OpenAI (optional) ---
set_if_empty OPENAI_API_KEY "$(get_param "$PREFIX/mantle/api_key")"
set_if_empty OPENAI_BASE_URL "$(get_param "$PREFIX/mantle/base_url")"
set_if_empty OPENAI_PROJECT_ID "$(get_param "$PREFIX/mantle/project_id")"
set_if_empty OPENAI_MODEL "$(get_param "$PREFIX/mantle/model")"

# Sensible defaults when SSM supplied DB pieces but not connection driver
set_if_empty DB_CONNECTION pgsql
set_if_empty DB_PORT 5432

exit 0
