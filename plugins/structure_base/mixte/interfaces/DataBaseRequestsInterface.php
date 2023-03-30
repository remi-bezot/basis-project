<?php

interface DataBaseRequestsInterface
{
    public function query($statement);
    public function execute($statement,$attributes,$one=false);
}