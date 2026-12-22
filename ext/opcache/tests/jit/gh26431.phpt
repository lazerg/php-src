--TEST--
GH-26431 (Tracing JIT: assertion failure in jit_ZVAL_ADDR from zend_jit_assign_dim_op)
--CREDITS--
haoxintu
--INI--
opcache.enable=1
opcache.enable_cli=1
opcache.file_update_protection=0
opcache.jit_buffer_size=64M
opcache.jit=tracing
opcache.jit_hot_loop=1
--EXTENSIONS--
opcache
--FILE--
<?php
function f($a, $k, $v) {
    for ($i = 0; $i < 2; $i++) {
        $a[$k] += $v;
        echo $a[$k];
    }
    echo "\n";
}
function g($a, $k) {
    for ($i = 0; $i < 2; $i++) {
        $x = $i + 1;
        $a[$k] += $x;
        echo $a[$k];
    }
    echo "\n";
}
f([], 1, false);
g([], 1);
?>
--EXPECTF--
Warning: Undefined array key 1 in %s on line %d
00

Warning: Undefined array key 1 in %s on line %d
13
