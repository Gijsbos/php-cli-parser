<?php
declare(strict_types=1);

namespace gijsbos\CLIParser\CLIDocs;

use PHPUnit\Framework\TestCase;

/**
 * CommandLineDocsTest
 */
final class CommandLineDocsTest extends TestCase
{
    public static function setupBeforeClass() : void
    {

    }

    protected function setUp() : void
    {

    }

    public function testCreate()
    {
        $cliDocs = new CLIDocs();
        $cliDocs->setMaxDepth(1);
        $cliDocs->create([
            
            new CLIDocsCommand('role', "Role related functions", [

                    new CLIDocsCommand('get', "Retrieves a role", [
                        new CLIDocsArg('roleId', 'string', 'Role id'),
                        new CLIDocsOption('ownerId', 'string', 'Owner id', true)
                    ]),

                    new CLIDocsCommand('create', "Create a new role", [
                        new CLIDocsArg('name', 'string', "Name of role"),
                        new CLIDocsArg('ownerId', 'string', "Owner id of role", true)
                    ]),
                ]
            ),

        ]);
        // $cliDocs->print();
        $this->assertTrue(true);
    }
}