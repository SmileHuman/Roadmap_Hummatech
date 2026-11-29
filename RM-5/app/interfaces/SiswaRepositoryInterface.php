<?php

namespace App\Interfaces;

interface SiswaRepositoryInterface
{
    public function index();

    public function show(string $id);

    public function store(array $data);

    public function update(string $id, array $data);

    public function delete(int $id);
}
