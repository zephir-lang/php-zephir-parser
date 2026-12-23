--TEST--
Property shortcuts with a visibility (zephir#2872)
--SKIPIF--
<?php include(__DIR__ . '/../skipif.inc'); ?>
--FILE--
<?php
// A shortcut may name the visibility of its accessor. Without one the node has
// no `visibility` key, as before; with one it holds a one-item list.
$code =<<<ZEP
class Example
{
	protected config { protected get, protected set };

	protected name = "" { get, protected set };

	private secret { private get };

	protected int count = 0 { public get };

	protected int|string key { protected get };

	protected LIMIT = 1 { protected get };
}
ZEP;

$ir = zephir_parse_file($code, '(eval code)');
foreach ($ir[0]['definition']['properties'] as $property) {
	$shortcuts = [];
	foreach ($property['shortcuts'] as $shortcut) {
		$shortcuts[] = (isset($shortcut['visibility']) ? implode(',', $shortcut['visibility']) . ' ' : '')
			. $shortcut['name'];
	}

	echo $property['name'], ': ', implode(', ', $shortcuts), "\n";
}

echo implode(',', array_keys($ir[0]['definition']['properties'][0]['shortcuts'][0])), "\n";

foreach (['protected private get', 'static get', 'protected'] as $shortcut) {
	$ir = zephir_parse_file("class Example { protected a { $shortcut }; }", '(eval code)');
	echo $shortcut, ': ', $ir['type'] ?? 'parsed', "\n";
}
?>
--EXPECT--
config: protected get, protected set
name: get, protected set
secret: private get
count: public get
key: protected get
LIMIT: protected get
type,visibility,name,file,line,char
protected private get: error
static get: error
protected: error
