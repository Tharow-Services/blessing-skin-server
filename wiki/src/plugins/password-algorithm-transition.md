# Password Algorithm Switch

When you want to switch the password encryption algorithm of the skin site, you can use this plugin to allow existing users to transition.
For example, when a skin site has been running for some time and data integration is required, it may be necessary to modify the algorithm. In such cases, this plugin can be used to ensure that existing users can still log in without any issues.

Although this plugin allows multiple algorithms to be used simultaneously, please do not consider this a feature. This plugin is merely a workaround.

## How to Use

This plugin does not have a configuration page. All configurations are done by modifying `.env` .

1.  First, add a configuration item named `PASSWORD_METHODS`.

2.  Use commas (in English) as separators and enter the names of the algorithms to be used in the `PASSWORD_METHODS` field.Note that the new algorithm should be placed first.

3.  Modify the existing `SALT` variable.Similarly, separate with commas and enter the salts required by the algorithms used above in order.If an algorithm does not require a salt, simply use a comma and enter the salt for the next algorithm.

4.  Also, make sure that the existing variable `PWD_METHOD` is the new algorithm you want to use.

## Example

Suppose we now need to switch to `BCRYPT`, and we want to be compatible with the `SALTED2MD5` and `SHA512` algorithms.

We know that Bcrypt and SHA512 do not require salt, while `SALTED2MD5` does.

Then `.env` should be filled in as shown below.

```
PASSWORD_METHODS = BCRYPT,SALTED2MD5,SHA512
SALT = ,deadbeef,
```

Did you notice?Although only `SALTED2MD5` requires a salt, we still need to enter two commas in the `SALT` field, which correspond one-to-one with the `PASSWORD_METHODS` above.If these commas are omitted, password verification will fail.

## Finally

,
when you decide to deactivate this plugin, please modify the `SALT` variable accordingly so that it has only one salt and corresponds to`PWD_METHOD` .
