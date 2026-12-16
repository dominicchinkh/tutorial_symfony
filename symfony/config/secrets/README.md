# Symfony Secrets

## Generate keys

```bash
# dev environment
php bin/console secrets:generate-keys

# prod environment
APP_RUNTIME_ENV=prod php bin/console secrets:generate-keys

# rotate existing keys
php bin/console secrets:generate-keys --rotate
```

## Manage secrets

```bash
# create or update a secret
php bin/console secrets:set MY_SECRET

# list secrets (add --reveal to show values)
php bin/console secrets:list --reveal

# reveal a single secret
php bin/console secrets:reveal MY_SECRET

# remove a secret
php bin/console secrets:remove MY_SECRET
```

## Use in configuration

Reference a secret like an environment variable:

```yaml
my_secret: '%env(SECRET)%'
```

> **Note:** Be careful not to define a secret and an environment variable with
> the same name: environment variables override secrets.
