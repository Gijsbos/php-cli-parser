<?php
declare(strict_types=1);

namespace gijsbos\CLIParser\CLIDocs;

/**
 * CLIDocsArg
 */
class CLIDocsArg
{
    private string $name;
    private string $type;
    private string $description;
    private bool $optional;
    private int $depth;
    private null|CLIDocs $parent;

    /**
     * __construct
     */
    public function __construct(string $name, string $type, string $description = "", bool $optional = false)
    {
        $this->name = $name;
        $this->type = $type;
        $this->description = $description;
        $this->optional = $optional;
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
     * getType
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * getDescription
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * isOptional
     */
    public function isOptional()
    {
        return $this->optional;
    }

    /**
     * setDepth
     */
    public function setDepth(int $depth)
    {
        $this->depth = $depth;
    }

    /**
     * getDepth
     */
    public function getDepth()
    {
        return $this->depth;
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
    public function setParent(CLIDocs $parent)
    {
        $this->parent = $parent;
    }
    
    /**
     * getFullName
     */
    public function getFullName()
    {
        $name = $this->name;
        $name = $this->isOptional() ? "<{$name}?>" : "<{$name}>";
        return $this->getParent()->formatCommand($name, $this->depth);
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
        return strlen($this->getFullNameWithLeadingSpaces());
    }

    /**
     * setupForPrint
     */
    public function setupForPrint(CLIDocs $parent, int $depth)
    {
        $this->setParent($parent);
        $this->setDepth($depth);
    }

    /**
     * print
     */
    public function print(int $maxCharacterSpace)
    {
        if(!$this->getParent()->canPrintDepth($this->getDepth()))
            return false;

        echo(print_key_value_spacing($this->getFullNameWithLeadingSpaces(), $this->description, $maxCharacterSpace, $this->getParent()->getTabsIsSpaces(), CLIDocs::colorCodeKeySanitizer()) . "\n");
    }
}