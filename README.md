# Terminus Node Logs Plugin

[![Actively Maintained](https://img.shields.io/badge/Pantheon-Actively_Maintained-yellow?logo=pantheon&color=FFDC28)](https://pantheon.io/docs/oss-support-levels#actively-maintained-support)

[![Terminus v4.x Compatible](https://img.shields.io/badge/terminus-4.x%20--%203.x-green.svg)]

A simple plugin for Terminus-CLI to demonstrate how to add new commands.

Adds commands 'hello' and 'auth:hello' to Terminus. Learn more about Terminus Plugins in the
[Terminus Plugins documentation](https://pantheon.io/docs/terminus/plugins)

## Configuration

These commands require no configuration

## Usage
* `terminus node:logs:build:list [<site>.<env>]`
* `terminus node:logs:build:get <site>.<env> <build_id> [<destination>]`
* `terminus node:logs:runtime:get <site>.<env>`

## Installation

To install this plugin using Terminus 3:
```
terminus self:plugin:install terminus-node-logs-plugin
```

## Help
Run `terminus help node:logs:build:list` for help.
