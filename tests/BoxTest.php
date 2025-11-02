<?php
/*
 * Box - PHP Dependency Injection Container
 * Copyright © Valvoid
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 *
 * SPDX-License-Identifier: GPL-3.0-or-later
 */

namespace Valvoid\Box\Tests;

use Throwable;
use Valvoid\Box\Box;
use Valvoid\Box\Tests\Mocks\AbstractMock;
use Valvoid\Box\Tests\Mocks\ChainMock;
use Valvoid\Box\Tests\Mocks\NullableMock;
use Valvoid\Box\Tests\Mocks\PointMock;

class BoxTest extends Test
{
    protected string|array $coverage = Box::class;
    protected Box $box;

    public function __construct()
    {
        $this->box = new Box;

        $this->testNullableArguments();
        $this->testDefaultArguments();
        $this->testOnDemandArguments();
        $this->testIndividualInstance();
        $this->testSharableInstance();
        $this->testAbstraction();
        $this->testUnset();
        $this->testChain();
        $this->testOnDemandChain();
    }

    public function testNullableArguments(): void
    {
        try {
            $this->box->inject(NullableMock::class, two: null);
            $mock = $this->box->get(NullableMock::class,
                one: "any", three: null);

            if (!($mock instanceof NullableMock) ||
                $mock->one !== "any" ||
                $mock->two !== null ||
                $mock->three !== null)
                $this->handleFailedTest();

        } catch (Throwable) {
            $this->handleFailedTest();
        }
    }

    public function testOnDemandChain(): void
    {
        try {

            // drop defaults and shareable
            $this->box->unset(PointMock::class);
            $point = $this->box->get(ChainMock::class,

                x:333, y: 2)->point;

            if (!($point instanceof PointMock) ||
                $point->x !== 333.0 ||
                $point->y !== 2.0)
                $this->handleFailedTest();

        } catch (Throwable) {
            $this->handleFailedTest();
        }
    }

    public function testChain(): void
    {
        try {
            $point = $this->box->get(ChainMock::class)
                ->point;

            if (!($point instanceof PointMock) ||
                $point->x !== 1.0 ||
                $point->y !== 2.0)
                $this->handleFailedTest();

        } catch (Throwable) {
            $this->handleFailedTest();
        }
    }

    public function testOnDemandArguments(): void
    {
        try {
            $point = $this->box->get(PointMock::class,

                // override
                x: 1.5,
                y: 2.5);

            if (!($point instanceof PointMock) ||
                $point->x !== 1.5 ||
                $point->y !== 2.5)
                $this->handleFailedTest();

        } catch (Throwable) {
            $this->handleFailedTest();
        }
    }

    public function testDefaultArguments(): void
    {
        try {
            $this->box->inject(PointMock::class,

                x: 1.0,
                y: 2.0);

            $point = $this->box->get(PointMock::class);

            if (!($point instanceof PointMock) ||
                $point->x !== 1.0 ||
                $point->y !== 2.0)
                $this->handleFailedTest();

        } catch (Throwable) {
            $this->handleFailedTest();
        }
    }

    public function testIndividualInstance(): void
    {
        try {
            $firstPoint = $this->box->get(PointMock::class);
            $secondPoint = $this->box->get(PointMock::class);

            if ($firstPoint === $secondPoint)
                $this->handleFailedTest();

        } catch (Throwable) {
            $this->handleFailedTest();
        }
    }

    public function testSharableInstance(): void
    {
        try {
            $this->box->recycle(PointMock::class);

            $firstPoint = $this->box->get(PointMock::class);
            $secondPoint = $this->box->get(PointMock::class, x:3);

            if ($firstPoint !== $secondPoint)
                $this->handleFailedTest();

        } catch (Throwable) {
            $this->handleFailedTest();
        }
    }

    public function testAbstraction(): void
    {
        try {
            $this->box->map(PointMock::class, AbstractMock::class);

            $point = $this->box->get(AbstractMock::class);

            if (!($point instanceof PointMock) ||
                $point->x !== 1.0 ||
                $point->y !== 2.0)
                $this->handleFailedTest();

        } catch (Throwable) {
            $this->handleFailedTest();
        }
    }

    public function testUnset(): void
    {
        $this->box->unset(AbstractMock::class);

        try {
            $this->box->get(AbstractMock::class);

            $this->handleFailedTest();

        // cannot instantiate abstract class
        } catch (Throwable) {}
    }
}