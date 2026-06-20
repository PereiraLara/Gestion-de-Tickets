<?php

namespace PEREILAR\Model\Service;

interface CrudInterface
{
    public function create($entity);
    public function update($entity);
    public function delete(int $id);
    public function read(int $id);
}