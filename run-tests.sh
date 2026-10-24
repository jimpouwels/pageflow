#!/bin/sh
set -e
cd "$(dirname "$0")"
./vendor/bin/phpunit --bootstrap test/setup.php test
