#!/bin/bash

# Usage: ./setup.sh
# Installs composer dependencies and copies .env

if [ ! -f .env ]; then
  cp .env.example .env
  echo "Please edit .env before running migrations"
fi

if [ -f composer.json ]; then
  composer install
fi
