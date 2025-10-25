NO NAME PROJECT
===

This app is not named for now. Sorry for my english.

## How to dev

For using dev container, you need to install Docker or Podman.

Following doc use Podman :

```shell
podman-compose -f compose.dev.yml build
podman-compose -f compose.dev.yml up -d
podman-compose -f compose.dev.yml down
```

URL :

- app : http://localhost:8088/
- phpLDAPadmin : http://localhost:8089/

DAV account : admin / admin
