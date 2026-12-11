--TEST--
phpinfo() prints the basedir module section
--FILE--
<?php
var_dump(extension_loaded("basedir"));
phpinfo(INFO_MODULES);
?>
--EXPECTF--
bool(true)
%abasedir

%aVersion => 1.0.1
%aopen_basedir => %a
