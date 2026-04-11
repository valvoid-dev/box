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

namespace Valvoid\Box\Tests\Units;

use Error;
use Valvoid\Box\Box;
use Valvoid\Box\Tests\Units\Mocks\AbstractMock;
use Valvoid\Box\Tests\Units\Mocks\ChainMock;
use Valvoid\Box\Tests\Units\Mocks\NullableMock;
use Valvoid\Box\Tests\Units\Mocks\PointMock;
use Valvoid\Reflex\Test\Wrapper;

class BoxTest extends Wrapper
{
    public function testNullableArguments(): void
    {
        $box = new Box;

        $box->inject(NullableMock::class, two: null);

        $mock = $box->get(NullableMock::class,
            one: "any", three: null);

        if (!($mock instanceof NullableMock))
            $this->fail("Mock is not instance of " . NullableMock::class);

        $this->validate($mock->one)
            ->as("any");

        $this->validate($mock->two)
            ->as(null);

        $this->validate($mock->three)
            ->as(null);
    }

    public function testDefaultArguments(): void
    {
        $box = new Box;
        $box->inject(PointMock::class,
            x: 1.0,
            y: 2.0);

        $point = $box->get(PointMock::class);

        if (!($point instanceof PointMock))
            $this->fail("Mock is not instance of " . PointMock::class);

        $this->validate($point->x)
            ->as(1.0);

        $this->validate($point->y)
            ->as(2.0);
    }

    public function testOnDemandArguments(): void
    {
        $box = new Box;
        $box->inject(PointMock::class,
            x: 1.0,
            y: 2.0);

        $point = $box->get(PointMock::class,

                // override
                x: 1.5,
                y: 2.5);

        if (!($point instanceof PointMock))
            $this->fail("Mock is not instance of " . PointMock::class);

        $this->validate($point->x)
            ->as(1.5);

        $this->validate($point->y)
            ->as(2.5);
    }

    public function testIndividualInstance(): void
    {
        $box = new Box;
        $box->inject(PointMock::class,
            x: 1.0,
            y: 2.0);

        $this->validate($box->get(PointMock::class))
            ->asNot($box->get(PointMock::class));
    }

    public function testSharableInstance(): void
    {
        $box = new Box;
        $box->inject(PointMock::class,
            x: 1.0,
            y: 2.0);

        $box->recycle(PointMock::class);
        $this->validate($box->get(PointMock::class))
            ->as($box->get(PointMock::class,
                x:3));
    }

    public function testAbstraction(): void
    {
        $box = new Box;
        $box->map(PointMock::class, AbstractMock::class);
        $box->inject(PointMock::class,
            x: 1.0,
            y: 2.0);

        $point = $box->get(AbstractMock::class);

        if (!($point instanceof PointMock))
            $this->fail("Mock is not instance of " . PointMock::class);

        $this->validate($point->x)
            ->as(1.0);

        $this->validate($point->y)
            ->as(2.0);
    }

    public function testUnset(): void
    {
        $box = new Box;
        $box->map(PointMock::class, AbstractMock::class);
        $box->unset(AbstractMock::class);
        $this->expectException(Error::class);
        $box->get(AbstractMock::class);
    }

    public function testChain(): void
    {
        $box = new Box;
        $box->inject(PointMock::class,
            x: 1.0,
            y: 2.0);

        $point = $box->get(ChainMock::class)
            ->point;

        if (!($point instanceof PointMock))
            $this->fail("Mock is not instance of " . PointMock::class);

        $this->validate($point->x)
            ->as(1.0);

        $this->validate($point->y)
            ->as(2.0);

    }

    public function testOnDemandChain(): void
    {
        $box = new Box;
        $box->inject(PointMock::class,
            x: 1.0,
            y: 2.0);

        // drop defaults and shareable
        $box->unset(PointMock::class);
        $point = $box->get(ChainMock::class,
            x:333, y: 2)->point;

        if (!($point instanceof PointMock))
            $this->fail("Mock is not instance of " . PointMock::class);

        $this->validate($point->x)
            ->as(333.0);

        $this->validate($point->y)
            ->as(2.0);
    }
}