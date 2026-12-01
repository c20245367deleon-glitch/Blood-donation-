# System Error Documentation Log

This log contains the issue reproduced during this inspection. The tests did
not reveal a functional error in `BloodDonationService`. The repeated
deprecation notice below is one configuration issue, not multiple distinct
errors.

## ERR-001

| Field | Record |
|---|---|
| **Error ID & Module** | ERR-001 — Database configuration (`config/database.php`, MySQL and MariaDB connection options) |
| **Date / Developer** | 2026-11-26 / Developer name not provided |
| **Error description** | Running the project's automated test suite produces a PHP 8.5 deprecation notice. The tests complete successfully. |
| **Error screenshot** | Not captured. The issue appeared in terminal output; no screenshot was supplied. |
| **Input data** | Command: `php artisan test`. No application form input or request payload is involved. |
| **Error log / code** | `Constant PDO::MYSQL_ATTR_SSL_CA is deprecated since 8.5, use Pdo\Mysql::ATTR_SSL_CA instead` |
| **Root cause** | Both MySQL and MariaDB options in `config/database.php` use `PDO::MYSQL_ATTR_SSL_CA`, which PHP 8.5 deprecates. |
| **Solution / steps taken** | **No fix has been applied.** Recommended steps: 1. Replace `PDO::MYSQL_ATTR_SSL_CA` with `Pdo\Mysql::ATTR_SSL_CA` in both connection option arrays. 2. Confirm the replacement is compatible with every PHP version supported by the project. 3. Re-run the test suite. |
| **Test data / verification** | Re-ran `php artisan test` on PHP 8.5.9: 163 assertions passed; 34 tests were marked deprecated due to the repeated warning. `php -l app\\Services\\BloodDonationService.php` reported no syntax errors. The deprecation remains, so this issue is **not resolved**. |
| **Resolved screenshot** | Not available; the warning has not been fixed. |

No ERR-002 or ERR-003 entries are included because no other distinct errors
were reproduced in the checks performed.
