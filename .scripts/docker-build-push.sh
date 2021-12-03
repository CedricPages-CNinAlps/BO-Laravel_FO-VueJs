#!/bin/bash

_CONTAINER_NAME=$1
_TAG_VERSION=$2

docker build -t registry.gitlab.com/groupemo/docker/${_CONTAINER_NAME}:latest -t registry.gitlab.com/groupemo/docker/${_CONTAINER_NAME}:${_TAG_VERSION} ./.docker/${_CONTAINER_NAME}
docker push registry.gitlab.com/groupemo/docker/${_CONTAINER_NAME}:latest
docker push registry.gitlab.com/groupemo/docker/${_CONTAINER_NAME}:${_TAG_VERSION}
