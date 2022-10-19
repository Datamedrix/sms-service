# Changelog

All notable changes to this project will be documented in this file. See [standard-version](https://github.com/conventional-changelog/standard-version) for commit guidelines.

### [2.0.1](https://github.com/Datamedrix/sms-service/compare/v2.0.0...v2.0.1) (2022-10-19)

### Bug Fixes

* **database/migrations:** Update `up()` and `down()` method header to be compatible with the updated `dmx/support-toolset` package definition. ([b2e5762](https://github.com/Datamedrix/sms-service/commit/b2e5762947aa7cfec46078b3aff78be510f30b2d))

# 2.0.0 (2022-10-19)

### Features

**BREAKING CHANGES**
* Increase supported PHP version to `^8.0`!
* Remove Laravel version support `<= 7.0`!

# 1.1.1 (2021-05-17)

### Misc.

* Config: Update default api base url.

# 1.1.0 (2021-03-01)

### Features

* Dispatcher
    * Implement an optional parameter to set the validity of the sms message. ([823823b](https://bitbucket.org/dswm/sms-service/commits/823823b))


# 1.0.0 (2020-11-20)

### Features

* Implement gateway class for the provider "SimpleSMS" and a command to send sms via console. ([60c333d](https://bitbucket.org/dswm/sms-service/commits/60c333d))
* Implement lib foundation classes, migration and configuration stub. ([d1fe4f0](https://bitbucket.org/dswm/sms-service/commits/d1fe4f0))
