<?php

interface ILegacyVacuumRobot {
    public function RotateRight(int $degrees);
    public function MoveForward(int $units);
}

interface IVacuumRobot {
    public function RotateRight(int $degrees);
    public function RotateLeft(int $degrees);
    public function MoveForward(int $units);
    public function MoveBackward(int $units);
}

class VacuumRobotAdepter implements IVacuumRobot
{
    public function __construct(
        private readonly ILegacyVacuumRobot $robot
    ) {

    }

    public function RotateRight(int $degrees)
    {
        $this->robot->RotateRight($degrees);
    }

    public function RotateLeft(int $degrees)
    {
        $left = 360 - $degrees;
        $this->robot->RotateRight($left);
    }

    public function MoveForward(int $units)
    {
        try {
            $this->robot->MoveForward($units);
        } catch (Throwable $e) {
            throw $e;
        }
    }

    public function MoveBackward(int $units)
    {
        $this->robot->RotateRight(180);

        try {
            $this->robot->MoveForward($units);
        } catch (Throwable $e) {
            throw $e;
        }
    }
}