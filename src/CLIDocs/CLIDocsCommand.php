<?php
declare(strict_types=1);

namespace gijsbos\CLIParser\CLIDocs;

/**
 * CLIDocsCommand
 */
class CLIDocsCommand
{
    private string $name;
    private string $description;
    private array $args;
    private int $depth;
    private null|CommandLineDocs $parent;

    /**
     * __construct
     */
    public function __construct(string $name, string $description, array $args = [])
    {
        $this->name = $name;
        $this->description = $description;
        $this->args = $args;
        $this->depth = 0;
        $this->parent = null;
    }

    /**
     * getName
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * getArgs
     */
    public function getArgs()
    {
        return $this->args;
    }

    /**
     * getDescription
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * setDepth
     */
    public function setDepth(int $depth)
    {
        $this->depth = $depth;
    }

    /**
     * getParent
     */
    public function getParent()
    {
        return $this->parent;
    }

    /**
     * setParent
     */
    public function setParent(CommandLineDocs $parent)
    {
        $this->parent = $parent;
    }

    /**
     * getFullName
     */
    public function getFullName()
    {
        return $this->getParent()->formatCommand($this->name, $this->depth);
    }

    /**
     * getLeadingSpaces
     */
    public function getLeadingSpaces()
    {
        return str_repeat(str_repeat(" ", $this->parent->getSpaces()), $this->depth);
    }

    /**
     * getFullNameWithLeadingSpaces
     */
    public function getFullNameWithLeadingSpaces()
    {
        return $this->getLeadingSpaces() . $this->getFullName();
    }

    /**
     * getMaxFormatLength
     */
    public function getMaxFormatLength() : int
    {
        $maxLength = strlen($this->getFullNameWithLeadingSpaces());

        foreach($this->args as $arg)
        {
            $length = $arg->getMaxFormatLength();

            if($length > $maxLength)
                $maxLength = $length;
        }

        return $maxLength;
    }

    /**
     * setupForPrint
     */
    public function setupForPrint(CommandLineDocs $parent, int $depth)
    {
        $this->setParent($parent);
        $this->setDepth($depth);

        // Do in children
        foreach($this->args as $arg)
            $arg->setupForPrint($parent, $depth + 1);
    }

    /**
     * print
     */
    public function print(int $maxCharacterSpace)
    {
        // Stop
        if(!$this->getParent()->canPrintDepth($this->depth))
            return false;

        // Print current command
        echo(print_key_value_spacing($this->getFullNameWithLeadingSpaces(), $this->getDescription(), $maxCharacterSpace, $this->getParent()->getTabsIsSpaces(), CommandLineDocs::colorCodeKeySanitizer()) . "\n");
        
        // Sub commands present
        foreach($this->args as $arg)
        {
            if($arg instanceof CLIDocsCommand)
            {
                $arg->print($maxCharacterSpace);
            }
            else if($arg instanceof CLIDocsArg || $arg instanceof CLIDocsOption || $arg instanceof CLIDocsFlag)
            {
                $arg->print($maxCharacterSpace);
            }
        }
    }
}