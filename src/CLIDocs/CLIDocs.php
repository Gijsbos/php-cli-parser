<?php
declare(strict_types=1);

namespace gijsbos\CLIParser\CLIDocs;

/**
 * CLIDocs
 */
class CLIDocs
{
    private int $spaces;
    private int $tabsIsSpaces;
    private null|int $maxDepth;
    private null|string $title;
    private array $commands;
    private array $colorCodes;
    
    /**
     * __construct
     */
    public function __construct(int $spaces = 2)
    {
        $this->spaces = $spaces;
        $this->tabsIsSpaces = 8;
        $this->maxDepth = null;
        $this->title = null;
        $this->commands = [];
        $this->colorCodes = [];
    }

    /**
     * colorCodeKeySanitizer
     */
    public static function colorCodeKeySanitizer()
    {
        return function($key)
        {
            return preg_replace("/\033\[0;\d{1,2}m(.+?)\033\[0m/","$1", $key);
        };
    }

    /**
     * getSpaces
     */
    public function getSpaces() : int
    {
        return $this->spaces;
    }
    
    /**
     * setSpaces
     */
    public function setSpaces(int $spaces)
    {
        $this->spaces = $spaces;
    }

    /**
     * getTabsIsSpaces
     */
    public function getTabsIsSpaces() : int
    {
        return $this->tabsIsSpaces;
    }
    
    /**
     * setTabsIsSpaces
     */
    public function setTabsIsSpaces(int $tabsIsSpaces)
    {
        $this->tabsIsSpaces = $tabsIsSpaces;
    }

    /**
     * getMaxDepth
     */
    public function getMaxDepth()
    {
        return $this->maxDepth;
    }
    
    /**
     * setMaxDepth
     */
    public function setMaxDepth(int $maxDepth)
    {
        $this->maxDepth = $maxDepth;
    }

    /**
     * canPrintDepth
     */
    public function canPrintDepth(int $depth)
    {
        return $this->maxDepth === null || $depth <= $this->maxDepth;
    }

    /**
     * setTitle
     */
    public function setTitle(string $title)
    {
        $this->title = $title;
    }

    /**
     * setColorCodes
     *  Sets colors based on depth e.g.
     *  [
     *      0 => 'green'
     *  ]
     *  will color the first level green
     */
    public function setColorCodes(array $colorCodes)
    {
        $this->colorCodes = $colorCodes;
    }

    /**
     * formatCommand
     */
    public function formatCommand(string $command, int $depth)
    {
        if(count($this->colorCodes) == 0 || count($this->colorCodes) < $depth || @$this->colorCodes[$depth] == null)
            return $command;

        return cli_color($command, $this->colorCodes[$depth]);
    }

    /**
     * create
     * 
     * @param CommandLineDocsCommand[] $command
     */
    public function create(array $commands)
    {
        $this->commands = $commands;
    }

    /**
     * getMaxFormatLength
     */
    private function getMaxFormatLength() : int
    {
        $maxLength = 0;

        foreach($this->commands as $command)
        {
            $length = $command->getMaxFormatLength();

            if($length > $maxLength)
                $maxLength = $length; 
        }

        return $maxLength;
    }

    /**
     * Calculates the maximum space required in tabs, rounded upwards
     * 
     * e.g.
     * tab = 4 spaces
     * 
     * word is 6 characters, this is 2 * 4 spaces.
     */
    private function getMaxCharacterSpace()
    {
        return $this->getMaxFormatLength() + intval(($this->tabsIsSpaces / 2));
    }

    /**
     * setupForPrint
     */
    private function setupForPrint()
    {
        foreach($this->commands as $command)
        {
            $command->setupForPrint($this, 0);
        }
    }

    /**
     * print
     */
    public function print()
    {
        $this->setupForPrint();

        // Print title
        if(is_string($this->title))
            echo("{$this->title}\n");

        // Get max char space
        $maxCharacterSpace = $this->getMaxCharacterSpace();

        // Print commands
        foreach($this->commands as $command)
            $command->print($maxCharacterSpace);
    }
}