## Overview
In this coding challenge, your task is to implement an adapter that allows objects
of ILegacyVacuumRobot to be used wherever an IVacuumRobot is required. This
exercise focuses on the software design pattern known as the Adapter Pattern,
which allows incompatible interfaces to work together. The vacuuming functionality
or algorithm itself is not the focus of this task; rather, it's about making
the two different types of robot vacuums compatible with a method that expects
an IVacuumRobot type.

## Background
You are given two interfaces for robot vacuums with slightly different capabilities:

```ILegacyVacuumRobot```

 - An older model that can rotate right and move forward.

```IVacuumRobot```

 - A newer model that can rotate both right and left, move forward, and also move backward.

## Task
Your goal is to enable objects of ```ILegacyVacuumRobot``` to be used with the VacuumRoom
method, which expects an object of type ```IVacuumRobot```. To achieve this, you need
to create an adapter class.

## Requirements
**Create an Adapter Class**: This class should implement the ```IVacuumRobot``` interface
and hold an instance of ```ILegacyVacuumRobot```. The adapter will translate calls
from the IVacuumRobot interface to the ```ILegacyVacuumRobot``` interface.
Implement Interface Methods: You need to implement all methods of the ```IVacuumRobot```
interface in your adapter class. For methods that ```ILegacyVacuumRobot``` cannot support
directly (e.g., **RotateLeft**, **MoveBackwards**), you must devise a workaround using
the available ```ILegacyVacuumRobot``` capabilities. Remember, you can only use positive
integers for the inputs. Handle Exceptions: Both interfaces define a **MoveForward**
method that can throw an obstacle hit exception, which includes the number of units.
Ensure your adapter correctly handles or forwards these exceptions as needed.

