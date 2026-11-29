## AuthMe Data Integration

With this plugin, Authme can use the `users` table in the Skin Station database to store data, and players can directly log in to the game using the character name and password linked on Skin Station.
This allows players to register accounts uniformly from the skin site, preventing malicious registrations within the game.

### Configuring the Skin Site

Before installing the Skin Site, please [change your password encryption algorithm](https://github.com/bs-community/blessing-skin-server/wiki/%E5%A6%82%E4%BD%95%E5%A1%AB%E5%86%99-.env-%E9%85%8D%E7%BD%AE%E6%96%87%E4%BB%B6#-%E5%AE%89%E5%85%A8%E7%9B%B8%E5%85%B3) in the `.env` file .

Whatever is entered in `passwordHash` in Authme's `config.yml` should be entered in `PWD_METHOD` in the Skin Site's `.env` .If the password encryption algorithm is changed after the Skin Site has been installed, all previously registered users will ** [be unable to log in] ** (they can be reset using the password recovery function).

The currently supported password hash algorithms are as follows:

- `BCRYPT` Blessing Skin's default algorithm, compatible with the Flarum forum program
- `SHA256` AuthMe's default algorithm
- `SALTED2MD5` is compatible with Discuz!and Phpwind forum software
- `SALTEDSHA512`

### Configure Authme

Open the Authme plugin configuration file `config.yml` and modify the following items:

```yaml
DataSource:
backend: 'MYSQL' # or SQLITE
# Host, port, username, password, and database name of the skin site database
mySQLHost: '127.0.0.1'
mySQLPort: '3306'
mySQLUsername: 'username'
mySQLPassword: 'secret'
# If using SQLite, enter the relative path of the database file relative to the Authme configuration file,
# And make sure that the database file has the extension .db, but do not include this extension when configuring it.(Authme will forcibly add it itself)
mySQLDatabase: 'blessing-skin'
# The name of the users table for the skin site. If a table prefix is set, remember to add it.
mySQLTablename: 'users'
# Change this to uid; all other columns can remain at their default values
mySQLColumnId: 'uid'
```

If your Authme 's`passwordHash`uses`SALTED2MD5` or `SALTEDSHA512`, then you also need to modify these items:

```yaml
ExternalBoardOptions:
# Change to salt
mySQLColumnSalt: 'salt'
settings:
security:
# Change to 6
doubleMD5SaltLength: 6
```

### Note

If Authme in the game indicates that the password is incorrect, try asking the player to log in to the skin site again to refresh the password hash.

Users registered with Authme can also log in to the skin site directly using their in-game character name and password.
