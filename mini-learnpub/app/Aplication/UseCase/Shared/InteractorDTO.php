<?php

namespace MiniLearnpub\Aplication\UseCase\shared;

abstract class InteractorDTO
{

    public function getData() : array {
        $reflex = new \ReflectionObject($this);
        $props = $reflex->getProperties(\ReflectionProperty::IS_PUBLIC);

        $propsData = [];
        foreach ($props as $prop) {
            $propsData[$prop->getName()] = $prop->getValue($this);
        }

        return $propsData;
    }

}
