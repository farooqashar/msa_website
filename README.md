# MIT Muslim Student Association (MSA) Website files

This repository contains some files that are served on the MIT MSA's website located at http://msa.mit.edu/. 

## Members Corner access list

`members.php` checks the visitor's Kerberos username against a member list: a plain text file with one username per line. The list is not in this repo. Keep it somewhere outside the web root on the server, then point the page at it in one of two ways:

- set the `MSA_ACCESS_FILE` environment variable to the file's full path (for example `SetEnv MSA_ACCESS_FILE /path/to/msa_access.txt` in `.htaccess`), or
- copy `config.example.php` to `config.php` (gitignored) and set `MSA_ACCESS_FILE` there.

If the list is missing or can't be read, the page denies everyone and says the member list isn't configured.
