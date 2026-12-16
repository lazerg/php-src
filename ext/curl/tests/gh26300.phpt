--TEST--
GH-26300 (CURLOPT_SHARE failing during an active transfer leaks the active CurlShareHandle)
--CREDITS--
dixyes
--EXTENSIONS--
curl
--SKIPIF--
<?php
if (curl_version()['version_number'] < 0x081600) {
    exit("skip: requires curl >= 8.22.0");
}
?>
--FILE--
<?php
include 'server.inc';
$host = curl_cli_server_start();

$sh1 = curl_share_init();
$sh2 = curl_share_init();

$ch = curl_init("{$host}/get.inc");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SHARE, $sh1);
unset($sh1);

$called = false;
curl_setopt($ch, CURLOPT_HEADERFUNCTION, function (CurlHandle $ch, string $header) use ($sh2, &$called): int {
    if (!$called) {
        $called = true;
        var_dump(curl_setopt($ch, CURLOPT_SHARE, $sh2));
        var_dump(curl_errno($ch) === CURLE_BAD_FUNCTION_ARGUMENT);
    }
    return strlen($header);
});

var_dump(curl_exec($ch));
?>
--EXPECT--
bool(false)
bool(true)
string(25) "Hello World!
Hello World!"
