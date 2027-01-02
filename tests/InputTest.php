<?php

namespace Pilipinews\Common;

/**
 * @package Pilipinews
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class InputTest extends Testcase
{
    /**
     * @return void
     */
    public function test_array_with_data()
    {
        // Create test data with as complex array ---
        $data = array('name' => 'Common');

        $data['items'] = array();

        $item = array('id' => 1, 'name' => 'Sample');

        $data['items'][] = $item;

        $item = array('id' => 2, 'name' => 'Plesam');

        $data['items'][] = $item;
        // ------------------------------------------

        $input = new Input($data);

        $temp = $input->asArray('items');

        $expect = array('id' => 2, 'name' => 'Plesam');

        $actual = $temp[1]->getData();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_array_with_missing_key()
    {
        $input = new Input(array('test' => 'value'));

        $expect = array();

        $actual = $input->asArray('test');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_bool_with_bool()
    {
        $data = array('test' => false);

        $input = new Input($data);

        $actual = $input->getAsBool('test');

        $this->assertFalse($actual);
    }

    /**
     * @return void
     */
    public function test_bool_with_float()
    {
        $data = array('test' => 1.1);

        $input = new Input($data);

        $actual = $input->getAsBool('test');

        $this->assertFalse($actual);
    }

    /**
     * @return void
     */
    public function test_bool_with_int()
    {
        $data = array('test' => 1);

        $input = new Input($data);

        $actual = $input->getAsBool('test');

        $this->assertTrue($actual);
    }

    /**
     * @return void
     */
    public function test_bool_with_null()
    {
        $data = array('test' => 'hello');

        $input = new Input($data);

        $actual = $input->getAsBool('test');

        $this->assertFalse($actual);
    }

    /**
     * @return void
     */
    public function test_bool_with_str()
    {
        $data = array('test' => '1');

        $input = new Input($data);

        $actual = $input->getAsBool('test');

        $this->assertTrue($actual);
    }

    /**
     * @return void
     */
    public function test_data_with_assoc_array()
    {
        // Create test data as associative array ---
        $data = array('name' => 'Common');

        $data['temp'] = array('name' => 'Sample');
        // -----------------------------------------

        $input = new Input($data);

        $temp = $input->asData('temp');

        $expect = 'Sample';

        $actual = $temp->asStr('name');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_empty_key()
    {
        $input = new Input(array());

        $actual = $input->getAsInt('test');

        $this->assertNull($actual);
    }

    /**
     * @return void
     */
    public function test_float_with_bool()
    {
        $data = array('test' => false);

        $input = new Input($data);

        $actual = $input->getAsFloat('test');

        $this->assertNull($actual);
    }

    /**
     * @return void
     */
    public function test_float_with_float()
    {
        $data = array('test' => 100.20);

        $input = new Input($data);

        $actual = $input->getAsFloat('test');

        $this->assertEquals(100.20, $actual);
    }

    /**
     * @return void
     */
    public function test_float_with_int()
    {
        $data = array('test' => 1000);

        $input = new Input($data);

        $actual = $input->getAsFloat('test');

        $this->assertEquals(1000, $actual);
    }

    /**
     * @return void
     */
    public function test_float_with_null()
    {
        $data = array('test' => null);

        $input = new Input($data);

        $actual = $input->getAsFloat('test');

        $this->assertNull($actual);
    }

    /**
     * @return void
     */
    public function test_float_with_str()
    {
        $data = array('test' => '10000');

        $input = new Input($data);

        $actual = $input->getAsFloat('test');

        $this->assertEquals(10000, $actual);
    }

    /**
     * @return void
     */
    public function test_int_array_as_empty()
    {
        $input = new Input($expect = array());

        $actual = $input->asIntArray('test');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_int_array_with_float()
    {
        $this->doExpectException('Exception');

        $items = array(1, 2.5, 3, '4', 5, 6);

        $data = array('test' => $items);

        $input = new Input($data);

        $input->asIntArray('test');
    }

    /**
     * @return void
     */
    public function test_int_array_with_int()
    {
        $expect = array(1, 2, 3, 4, 5, 6, 7);

        $data = array('test' => $expect);

        $input = new Input($data);

        $actual = $input->asIntArray('test');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_int_array_with_str()
    {
        $items = array(1, '2', 3, '4', 5, 6);

        $data = array('test' => $items);

        $expect = array(1, 2, 3, 4, 5, 6);

        $input = new Input($data);

        $actual = $input->asIntArray('test');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_int_with_bool()
    {
        $data = array('test' => true);

        $input = new Input($data);

        $actual = $input->getAsInt('test');

        $this->assertEquals(1, $actual);
    }

    /**
     * @return void
     */
    public function test_int_with_float()
    {
        $data = array('test' => 10.01);

        $input = new Input($data);

        $actual = $input->getAsInt('test');

        $this->assertNull($actual);
    }

    /**
     * @return void
     */
    public function test_int_with_int()
    {
        $data = array('test' => 10);

        $input = new Input($data);

        $actual = $input->getAsInt('test');

        $this->assertEquals(10, $actual);
    }

    /**
     * @return void
     */
    public function test_int_with_null()
    {
        $data = array('test' => '0000001');

        $input = new Input($data);

        $actual = $input->getAsInt('test');

        $this->assertNull($actual);
    }

    /**
     * @return void
     */
    public function test_int_with_str()
    {
        $data = array('test' => '1000');

        $input = new Input($data);

        $actual = $input->getAsInt('test');

        $this->assertEquals(1000, $actual);
    }

    /**
     * @return void
     */
    public function test_pure_float()
    {
        $data = array('test' => 100.234);

        $input = new Input($data);

        $actual = $input->getAsPureFloat('test');

        $this->assertEquals(100.234, $actual);
    }

    /**
     * @return void
     */
    public function test_pure_float_with_error()
    {
        $data = array('test' => 'hey');

        $input = new Input($data);

        $this->doExpectException('Exception');

        $input->getAsPureFloat('test');
    }

    /**
     * @return void
     */
    public function test_pure_integer()
    {
        $data = array('test' => 10000);

        $input = new Input($data);

        $actual = $input->getAsPureInt('test');

        $this->assertEquals(10000, $actual);
    }

    /**
     * @return void
     */
    public function test_pure_integer_with_error()
    {
        $data = array('test' => 'h');

        $input = new Input($data);

        $this->doExpectException('Exception');

        $input->getAsPureInt('test');
    }

    /**
     * @return void
     */
    public function test_pure_str()
    {
        $data = array('test' => '10000');

        $input = new Input($data);

        $actual = $input->getAsPureString('test');

        $this->assertEquals('10000', $actual);
    }

    /**
     * @return void
     */
    public function test_pure_str_with_error()
    {
        $data = array('test' => 10000);

        $input = new Input($data);

        $this->doExpectException('Exception');

        $input->getAsPureString('test');
    }

    /**
     * @return void
     */
    public function test_str_array_as_empty()
    {
        $input = new Input($expect = array());

        $actual = $input->asStrArray('test');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_str_array_with_int()
    {
        $this->doExpectException('Exception');

        $input = array('hello', 'world', 1);

        $data = array('test' => $input);

        $input = new Input($data);

        $input->asStrArray('test');
    }

    /**
     * @return void
     */
    public function test_str_array_with_str()
    {
        $expect = array('hello', 'world', '1');

        $data = array('test' => $expect);

        $input = new Input($data);

        $actual = $input->asStrArray('test');

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_str_with_bool()
    {
        $data = array('test' => false);

        $input = new Input($data);

        $actual = $input->getAsString('test');

        $this->assertNull($actual);
    }

    /**
     * @return void
     */
    public function test_str_with_float()
    {
        $data = array('test' => 100.2034);

        $input = new Input($data);

        $actual = $input->getAsString('test');

        $this->assertNull($actual);
    }

    /**
     * @return void
     */
    public function test_str_with_int()
    {
        $data = array('test' => 1000);

        $input = new Input($data);

        $actual = $input->getAsString('test');

        $this->assertNull($actual);
    }

    /**
     * @return void
     */
    public function test_str_with_null()
    {
        $data = array('test' => null);

        $input = new Input($data);

        $actual = $input->getAsString('test');

        $this->assertNull($actual);
    }

    /**
     * @return void
     */
    public function test_str_with_str()
    {
        $data = array('test' => '10000');

        $input = new Input($data);

        $actual = $input->getAsString('test');

        $this->assertEquals('10000', $actual);
    }
}
