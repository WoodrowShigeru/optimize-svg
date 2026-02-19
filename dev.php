<?php
/**
 * Dev environment interface.
 *
 * At this point, merely like the CLI, but with IVD support.
 *
 * @since 0.0.1
 * @author WoodrowShigeru <woodrow.shigeru@gmx.net>
 */

use OptimizeSvg\Optimizer;


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// IVD.
require_once str_replace('/', DIRECTORY_SEPARATOR, $_SERVER['DOCUMENT_ROOT'] .'/../ivd/autoload.php');

// optimizer.
require_once str_replace('/', DIRECTORY_SEPARATOR, './autoload.php');


$config = 0;
// $config = $config | Optimizer::CONFIG_KEEP_HIDDEN_NODES;
// $config = $config | Optimizer::CONFIG_KEEP_WHITESPACE;
// $config = $config | Optimizer::CONFIG_KEEP_NAMESPACES;
// $config = $config | Optimizer::CONFIG_KEEP_EMPTY_GROUPS;


if ($devswitch_test_dirs = FALSE) {
	// DIRECTORY.

	$input  = str_replace('/', DIRECTORY_SEPARATOR, './examples/circles');
	$output = str_replace('/', DIRECTORY_SEPARATOR, './examples/outdir');

	Optimizer::processDir($input, $output, $config);

	echo "Processed directory.";

	exit;


} else {
	// FILE.

	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/tiles.svg');
	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/dice-6.svg');
	$input = str_replace('/', DIRECTORY_SEPARATOR, './examples/circles/pink.svg');
	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/fileperm');
	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/locked');
	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/excited-friend.✔');
	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/nosvg.md');
	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/sneaky.svg');
	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/half.svg');
	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/double.svg');
	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/circles/empty.svg');
	// $input = str_replace('/', DIRECTORY_SEPARATOR, './examples/output.svg');
	// $input  = str_replace('/', DIRECTORY_SEPARATOR, './examples/circles/blue.svg');
	$output = str_replace('/', DIRECTORY_SEPARATOR, './examples/output.svg');
	// $output = str_replace('/', DIRECTORY_SEPARATOR, './examples/locked');


	// file testing.
	$optimizer = new Optimizer($input, $output, $config);
	$optimizer->optimize();
	$dumped = $optimizer->dump();
	ivd($dumped);
	$optimizer->save();
}

