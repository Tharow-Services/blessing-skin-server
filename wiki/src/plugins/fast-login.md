# Fast Login

This plugin can automatically add a record to FastLogin when a user passes the authenticity verification.

## Configuration

All configurations must be done by editing `.env` file with items below:

- `FAST_LOGIN_DRIVER` - Database driver, which only supports `mysql` (including MariaDB) and `sqlite`. Default value is `mysql`.
- `FAST_LOGIN_HOST` - Host of FastLogin's database.
- `FAST_LOGIN_PORT` - Port of FastLogin's database.
- `FAST_LOGIN_USERNAME` - Username of FastLogin's database.
- `FAST_LOGIN_PASSWORD` - Password of FastLogin's database.
- `FAST_LOGIN_DATABASE` - Name of FastLogin's data table.
