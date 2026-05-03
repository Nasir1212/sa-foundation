<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\CareerRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class CareerCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class CareerCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Career::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/career');
        CRUD::setEntityNameStrings('career', 'careers');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
   protected function setupListOperation()
{
    $this->crud->column('title');
    $this->crud->column('job_type');
    $this->crud->column('location');
    $this->crud->addColumn([
        'name'  => 'is_active',
        'label' => 'Status',
        'type'  => 'boolean',
        'options' => [0 => 'Inactive', 1 => 'Active']
    ]);
}

    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
  protected function setupCreateOperation()
{
    $this->crud->field('title')->type('text');
    $this->crud->addField([
        'name'  => 'job_type',
        'label' => 'Job Type',
        'type'  => 'select_from_array',
        'options' => [
            'Full-time' => 'Full-time',
            'Part-time' => 'Part-time',
            'Remote'    => 'Remote',
            'Hybrid'    => 'Hybrid',
        ],
        'allows_null' => false,
    ]);
    $this->crud->field('location')->type('text');
    $this->crud->field('description')->type('textarea');
    $this->crud->field('is_active')->type('boolean')->default(true);
}

    /**
     * Define what happens when the Update operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }
}
