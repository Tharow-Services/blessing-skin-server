# Batch Import Materials

This plugin provides a command-line-based method for importing textures.

## Usage To

enable this plugin, run this command in the root directory of BS :

```
php artisan texture:import {uploader} {directory}
```

Where the`uploader`parameter specifies the uploader of the texture, and its value is the uploader's UID;
The `directory` parameter is the directory where the texture files are located.

In addition, you can also specify the `--cape` parameter to indicate that ** all ** texture files in the directory are cape files;
You can specify the `--gbk` parameter to perform file name encoding conversion. If your system is Windows and you encounter garbled characters, you can try this option.

# Batch Import

This plugin provides a command-line program to import textures.

## Usage

Enable this plugin and enter the root of your site, then execute the command below:

```
php artisan texture:import {uploader} {directory}
```

The parameter`uploader` means the UID of the uploader.
The parameter `directory` refers to the path of the directory that contains textures.

Additionally, you can add the `--cape` flag to treat all textures as capes.
And you can add the `--gbk` flag to perform file name encoding conversion if you are using Windows and characters cannot be detected correctly.
