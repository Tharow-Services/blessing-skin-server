# Forum Data Integration

This plugin enables data interoperability between Blessing Skin and the user data of forum software such as Discuz!, Phpwind, and Flarum forum programs. Users can log in to the skin site using the username, email, and password of the forum program, and vice versa.It can be used in conjunction with data integration plugins for login systems such as [Authme](https://github.com/bs-community/blessing-skin-plugins/tree/master/authme-integration) to implement a unified account system both inside and outside the game.

## Plugin Configuration

To integrate forum data, please first modify your [password encryption algorithm](https://github.com/bs-community/blessing-skin-server/wiki/%E5%A6%82%E4%BD%95%E5%A1%AB%E5%86%99-.env-%E9%85%8D%E7%BD%AE%E6%96%87%E4%BB%B6#-%E5%AE%89%E5%85%A8%E7%9B%B8%E5%85%B3) in the `.env` configuration file of the skin site.If the password encryption algorithm is modified after the skin site has been installed, all users who have already registered will ** [be unable to log in] ** (they can reset their passwords using the password recovery function).

If you want to integrate with Discuz! or Phpwind , please change it to `SALTED2MD5`.If you want to integrate with Flarum, please change it to `BCRYPT` (this is the default algorithm used by Blessing Skin).

Next, please correctly fill in the following items on the configuration page of the "Forum Data Integration" plugin:

- The database address, port, username, and password of the forum program;
- Supports cross-database host integration (provided that the target database supports remote connections), but this may cause delays;
- The name of the user data table of the forum program (please fill it in according to your actual situation).

The default user data table name is` pre_ucenter_members` for Discuz, `pw_windid_user` for Phpwind, and `users` for Flarum.

## Important Notes-

If you are prompted that the password is incorrect when logging in to the forum, try asking the user to log in to the skin site again to refresh the password hash.

- After filling in the database information on the left and submitting it, please refresh this page once to make the settings take effect.
