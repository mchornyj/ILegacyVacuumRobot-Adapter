<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\Depends;

class ApplicationTest extends TestCase
{
    private string $interface = IVacuumRobot::class;

    private ?string $adapterClass;

    protected function setUp(): void
    {
        $this->adapterClass = $this->findIVacuumRobotAdapterImplementation(IVacuumRobot::class);
    }

    #[Test]
    public function vacuumRobotAdapterImplementationExists(): void
    {
        $this->assertNotEmpty($this->adapterClass, "No implementation of $this->interface found.");
    }

    #[Test]
    #[Depends(methodName: 'vacuumRobotAdapterImplementationExists')]
    public function willRotateForMovingBackward(): void
    {
        $mock = $this->createMock(ILegacyVacuumRobot::class);

        $mock->expects($this->once())
            ->method('RotateRight')
            ->with(180);

        $adapter = new VacuumRobotAdepter($mock);
        $adapter->MoveBackward(10);
    }

    #[Test]
    #[Depends(methodName: 'vacuumRobotAdapterImplementationExists')]
    public function willCalculateDegreesProperly(): void
    {
        $mock = $this->createMock(ILegacyVacuumRobot::class);

        $degrees = 100;

        $mock->expects($this->once())
            ->method('RotateRight')
            ->with(360 - $degrees);

        $adapter = new VacuumRobotAdepter($mock);
        $adapter->RotateLeft($degrees);
    }

    #[Test]
    #[Depends(methodName: 'vacuumRobotAdapterImplementationExists')]
    public function willThrowExceptionWhenMoveForward(): void
    {
        $mock = $this->createMock(ILegacyVacuumRobot::class);

        $mock->expects($this->once())
            ->method('MoveForward')
            ->willThrowException(new RuntimeException());

        $this->expectException(RuntimeException::class);

        $adapter = new VacuumRobotAdepter($mock);
        $adapter->MoveForward(100);
    }

    #[Test]
    #[Depends(methodName: 'vacuumRobotAdapterImplementationExists')]
    public function willThrowExceptionWhenMoveBackward(): void
    {
        $mock = $this->createMock(ILegacyVacuumRobot::class);

        $mock->expects($this->once())
            ->method('MoveForward')
            ->willThrowException(new RuntimeException());

        $this->expectException(RuntimeException::class);

        $adapter = new VacuumRobotAdepter($mock);
        $adapter->MoveBackward(100);
    }

    private function findIVacuumRobotAdapterImplementation(string $interfaceName): ?string
    {
        $allClasses = get_declared_classes();

        foreach ($allClasses as $className) {
            $reflection = new ReflectionClass($className);

            if ($reflection->isAbstract() || $reflection->isInterface() || !$reflection->implementsInterface($interfaceName)) {
                continue;
            }

            return $className;
        }

        return null;
    }
}
