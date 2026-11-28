<?php
// Copy this file to config.php (gitignored) and set the full path to the
// member list, one Kerberos username per line. Keep that file outside the
// web root so the web server never serves it.
// You can set the MSA_ACCESS_FILE environment variable instead, which takes
// precedence over this constant.
define('MSA_ACCESS_FILE', '/path/outside/web/root/msa_access.txt');
