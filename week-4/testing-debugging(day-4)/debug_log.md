# Day 4 Debugging Log

## 1. Automated Testing
- Created five PHPUnit feature tests.
- Tested homepage loading, user registration, user login, post creation, and post deletion.
- Result: All five feature tests passed.
- Complete test suite: 7 tests passed.

## 2. Laravel Debugbar
- Installed Laravel Debugbar v4.4.5.
- Inspected the Posts page at /posts.
- Database queries observed: 14.
- Memory usage observed: 3 MB.

## 3. Issues Identified and Resolved
- Debugbar was initially not visible because debug mode was disabled and package discovery had not completed.
- Enabled local debug mode, registered the package through Composer, rediscovered packages, and cleared cached configuration.
- Resolved the missing application encryption key by generating a Day 4 application key.
- Verified that the application loaded and Debugbar appeared.

## 4. Debugging with dump() and dd()
- Created a temporary /debug-demo route.
- Used dump() to inspect the calculated value 150; execution continued.
- Used dd() to inspect the calculated value 150; execution stopped immediately.
- Removed the temporary route after testing.

## 5. Application Logging
- Logged the message: Day 4 logging test successful.
- Verified the INFO entry in storage/logs/laravel.log.
- Result: Logging verified successfully.
