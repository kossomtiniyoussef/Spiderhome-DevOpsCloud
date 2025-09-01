<?php

class SymfonySerializerAdapter_0141a64 extends \FOS\RestBundle\Serializer\SymfonySerializerAdapter implements \ProxyManager\Proxy\VirtualProxyInterface
{
    private $valueHolder3cb57 = null;
    private $initializer310f1 = null;
    private static $publicProperties61436 = [
        
    ];
    public function serialize($data, $format, \FOS\RestBundle\Context\Context $context)
    {
        $this->initializer310f1 && ($this->initializer310f1->__invoke($valueHolder3cb57, $this, 'serialize', array('data' => $data, 'format' => $format, 'context' => $context), $this->initializer310f1) || 1) && $this->valueHolder3cb57 = $valueHolder3cb57;
        return $this->valueHolder3cb57->serialize($data, $format, $context);
    }
    public function deserialize($data, $type, $format, \FOS\RestBundle\Context\Context $context)
    {
        $this->initializer310f1 && ($this->initializer310f1->__invoke($valueHolder3cb57, $this, 'deserialize', array('data' => $data, 'type' => $type, 'format' => $format, 'context' => $context), $this->initializer310f1) || 1) && $this->valueHolder3cb57 = $valueHolder3cb57;
        return $this->valueHolder3cb57->deserialize($data, $type, $format, $context);
    }
    public static function staticProxyConstructor($initializer)
    {
        static $reflection;
        $reflection = $reflection ?? new \ReflectionClass(__CLASS__);
        $instance   = $reflection->newInstanceWithoutConstructor();
        \Closure::bind(function (\FOS\RestBundle\Serializer\SymfonySerializerAdapter $instance) {
            unset($instance->serializer);
        }, $instance, 'FOS\\RestBundle\\Serializer\\SymfonySerializerAdapter')->__invoke($instance);
        $instance->initializer310f1 = $initializer;
        return $instance;
    }
    public function __construct(\Symfony\Component\Serializer\SerializerInterface $serializer)
    {
        static $reflection;
        if (! $this->valueHolder3cb57) {
            $reflection = $reflection ?? new \ReflectionClass('FOS\\RestBundle\\Serializer\\SymfonySerializerAdapter');
            $this->valueHolder3cb57 = $reflection->newInstanceWithoutConstructor();
        \Closure::bind(function (\FOS\RestBundle\Serializer\SymfonySerializerAdapter $instance) {
            unset($instance->serializer);
        }, $this, 'FOS\\RestBundle\\Serializer\\SymfonySerializerAdapter')->__invoke($this);
        }
        $this->valueHolder3cb57->__construct($serializer);
    }
    public function & __get($name)
    {
        $this->initializer310f1 && ($this->initializer310f1->__invoke($valueHolder3cb57, $this, '__get', ['name' => $name], $this->initializer310f1) || 1) && $this->valueHolder3cb57 = $valueHolder3cb57;
        if (isset(self::$publicProperties61436[$name])) {
            return $this->valueHolder3cb57->$name;
        }
        $realInstanceReflection = new \ReflectionClass('FOS\\RestBundle\\Serializer\\SymfonySerializerAdapter');
        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder3cb57;
            $backtrace = debug_backtrace(false, 1);
            trigger_error(
                sprintf(
                    'Undefined property: %s::$%s in %s on line %s',
                    $realInstanceReflection->getName(),
                    $name,
                    $backtrace[0]['file'],
                    $backtrace[0]['line']
                ),
                \E_USER_NOTICE
            );
            return $targetObject->$name;
        }
        $targetObject = $this->valueHolder3cb57;
        $accessor = function & () use ($targetObject, $name) {
            return $targetObject->$name;
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $returnValue = & $accessor();
        return $returnValue;
    }
    public function __set($name, $value)
    {
        $this->initializer310f1 && ($this->initializer310f1->__invoke($valueHolder3cb57, $this, '__set', array('name' => $name, 'value' => $value), $this->initializer310f1) || 1) && $this->valueHolder3cb57 = $valueHolder3cb57;
        $realInstanceReflection = new \ReflectionClass('FOS\\RestBundle\\Serializer\\SymfonySerializerAdapter');
        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder3cb57;
            $targetObject->$name = $value;
            return $targetObject->$name;
        }
        $targetObject = $this->valueHolder3cb57;
        $accessor = function & () use ($targetObject, $name, $value) {
            $targetObject->$name = $value;
            return $targetObject->$name;
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $returnValue = & $accessor();
        return $returnValue;
    }
    public function __isset($name)
    {
        $this->initializer310f1 && ($this->initializer310f1->__invoke($valueHolder3cb57, $this, '__isset', array('name' => $name), $this->initializer310f1) || 1) && $this->valueHolder3cb57 = $valueHolder3cb57;
        $realInstanceReflection = new \ReflectionClass('FOS\\RestBundle\\Serializer\\SymfonySerializerAdapter');
        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder3cb57;
            return isset($targetObject->$name);
        }
        $targetObject = $this->valueHolder3cb57;
        $accessor = function () use ($targetObject, $name) {
            return isset($targetObject->$name);
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $returnValue = $accessor();
        return $returnValue;
    }
    public function __unset($name)
    {
        $this->initializer310f1 && ($this->initializer310f1->__invoke($valueHolder3cb57, $this, '__unset', array('name' => $name), $this->initializer310f1) || 1) && $this->valueHolder3cb57 = $valueHolder3cb57;
        $realInstanceReflection = new \ReflectionClass('FOS\\RestBundle\\Serializer\\SymfonySerializerAdapter');
        if (! $realInstanceReflection->hasProperty($name)) {
            $targetObject = $this->valueHolder3cb57;
            unset($targetObject->$name);
            return;
        }
        $targetObject = $this->valueHolder3cb57;
        $accessor = function () use ($targetObject, $name) {
            unset($targetObject->$name);
            return;
        };
        $backtrace = debug_backtrace(true, 2);
        $scopeObject = isset($backtrace[1]['object']) ? $backtrace[1]['object'] : new \ProxyManager\Stub\EmptyClassStub();
        $accessor = $accessor->bindTo($scopeObject, get_class($scopeObject));
        $accessor();
    }
    public function __clone()
    {
        $this->initializer310f1 && ($this->initializer310f1->__invoke($valueHolder3cb57, $this, '__clone', array(), $this->initializer310f1) || 1) && $this->valueHolder3cb57 = $valueHolder3cb57;
        $this->valueHolder3cb57 = clone $this->valueHolder3cb57;
    }
    public function __sleep()
    {
        $this->initializer310f1 && ($this->initializer310f1->__invoke($valueHolder3cb57, $this, '__sleep', array(), $this->initializer310f1) || 1) && $this->valueHolder3cb57 = $valueHolder3cb57;
        return array('valueHolder3cb57');
    }
    public function __wakeup()
    {
        \Closure::bind(function (\FOS\RestBundle\Serializer\SymfonySerializerAdapter $instance) {
            unset($instance->serializer);
        }, $this, 'FOS\\RestBundle\\Serializer\\SymfonySerializerAdapter')->__invoke($this);
    }
    public function setProxyInitializer(?\Closure $initializer = null) : void
    {
        $this->initializer310f1 = $initializer;
    }
    public function getProxyInitializer() : ?\Closure
    {
        return $this->initializer310f1;
    }
    public function initializeProxy() : bool
    {
        return $this->initializer310f1 && ($this->initializer310f1->__invoke($valueHolder3cb57, $this, 'initializeProxy', array(), $this->initializer310f1) || 1) && $this->valueHolder3cb57 = $valueHolder3cb57;
    }
    public function isProxyInitialized() : bool
    {
        return null !== $this->valueHolder3cb57;
    }
    public function getWrappedValueHolderValue()
    {
        return $this->valueHolder3cb57;
    }
}
