--TEST--
Static variables in a function body (zephir-lang/zephir#941)
--SKIPIF--
<?php include(__DIR__ . '/../skipif.inc'); ?>
--FILE--
<?php
$code =<<<ZEP
class Foo
{
	public function bar()
	{
		static a;
		static b = 1, C = strlen("x"), d;
		static::baz();
	}
}
ZEP;
$ir = zephir_parse_file($code, '(eval code)');
$statements = $ir[0]['definition']['methods'][0]['statements'];

foreach ($statements as $statement) {
	echo $statement['type'], ':';
	foreach (isset($statement['variables']) ? $statement['variables'] : array() as $variable) {
		echo ' ', $variable['variable'];
		if (isset($variable['expr'])) {
			echo '=', $variable['expr']['type'];
		}
	}
	echo "\n";
}

echo json_encode($statements[0]), "\n";

foreach (array('static;', 'static 5;', 'static int x;', 'static x = ;', 'static x, ;') as $invalid) {
	$ir = zephir_parse_file('class Foo { public function bar() { ' . $invalid . ' } }', '(eval code)');
	echo $ir['type'], "\n";
}
?>
--EXPECT--
static: a
static: b=int C=fcall d
scall:
{"type":"static","variables":[{"variable":"a","file":"(eval code)","line":5,"char":11}],"file":"(eval code)","line":6,"char":8}
error
error
error
error
error
