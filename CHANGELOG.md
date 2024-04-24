# Changelog

All notable changes to this project will be documented in this file. See [standard-version](https://github.com/conventional-changelog/standard-version) for commit guidelines.

## [4.0.0](https://github.com/Datamedrix/sms-service/compare/v3.1.0...v4.0.0) (2024-04-24)


### Features

* Add support for PHP > 8.2 and Laravel 11. ([c35dbf9](https://github.com/Datamedrix/sms-service/commit/c35dbf906f377c4622790060dd2c05766636030c))
* Implement a dispatcher interface to be able to overload the dispatcher.. ([85e82ab](https://github.com/Datamedrix/sms-service/commit/85e82abd3ca39125052d25a24c4838702efeeea1))
* Move gateway class name into config to be able to add new gateways on-demand. ([e3724d7](https://github.com/Datamedrix/sms-service/commit/e3724d76415679fcdd6b317fcae423c393767405))

### Bug Fixes

* Use correct config key to receive gateway configurations. ([31445a1](https://github.com/Datamedrix/sms-service/commit/31445a1be5bca5c1cd7b9935cb883464af01014d), [5e28311](https://github.com/Datamedrix/sms-service/commit/5e28311a42017d86c82bc6063278d12565219624))


## [3.1.0](https://github.com/Datamedrix/sms-service/compare/v3.0.1...v3.1.0) (2023-12-12)


### Features

* Add support for Laravel v10. ([2671289](https://github.com/Datamedrix/sms-service/commit/2671289d34a08e341e648094c1e787e3594e35fd))

### [3.0.1](https://github.com/Datamedrix/sms-service/compare/v3.0.0...v3.0.1) (2023-01-31)

### Bug Fixes

* **models:** Remove model trait to prevent re-define class properties. ([64a4a27](https://github.com/Datamedrix/sms-service/commit/64a4a2777abecad68e305b060e3d2c1bb9cfde95))

## [3.0.0](https://github.com/Datamedrix/sms-service/compare/v2.0.1...v3.0.0) (2023-01-30)

### Features

* Migrate to PHP v8.2. ([5e4b148](https://github.com/Datamedrix/sms-service/commit/5e4b148a67b1331aceebf53e3882cbced6e092d2))

* **BREAKING CHANGES**
* Increase supported PHP version to `^8.2`!
* Remove Laravel version support `<= 8.0`!

## [2.0.1](https://github.com/Datamedrix/sms-service/compare/v2.0.0...v2.0.1) (2022-10-19)

### Bug Fixes

* **database/migrations:** Update `up()` and `down()` method header to be compatible with the updated `dmx/support-toolset` package definition. ([b2e5762](https://github.com/Datamedrix/sms-service/commit/b2e5762947aa7cfec46078b3aff78be510f30b2d))

## 2.0.0 (2022-10-19)

### Features

**BREAKING CHANGES**
* Increase supported PHP version to `^8.0`!
* Remove Laravel version support `<= 7.0`!

## 1.1.1 (2021-05-17)

### Misc.

* Config: Update default api base url.

## 1.1.0 (2021-03-01)

### Features

* Dispatcher
    * Implement an optional parameter to set the validity of the sms message. ([823823b](https://bitbucket.org/dswm/sms-service/commits/823823b))


## 1.0.0 (2020-11-20)

### Features

* Implement gateway class for the provider "SimpleSMS" and a command to send sms via console. ([60c333d](https://bitbucket.org/dswm/sms-service/commits/60c333d))
* Implement lib foundation classes, migration and configuration stub. ([d1fe4f0](https://bitbucket.org/dswm/sms-service/commits/d1fe4f0))
