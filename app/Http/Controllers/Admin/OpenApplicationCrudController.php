<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\OpenApplicationRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class OpenApplicationCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class OpenApplicationCrudController extends CrudController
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
        CRUD::setModel(\App\Models\OpenApplication::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/open-application');
        CRUD::setEntityNameStrings('open application', 'open applications');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
protected function setupListOperation()
{
    CRUD::column('full_name');
    CRUD::column('email');
    CRUD::column('phone');

  
}
    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(OpenApplicationRequest::class);
        CRUD::setFromDb(); // set fields from db columns.

        /**
         * Fields can be defined using the fluent syntax:
         * - CRUD::field('price')->type('number');
         */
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
    
    protected function setupShowOperation()
    {
        $this->setupListOperation();
        $this->crud->addColumn([
            'name'     => 'resume', 
            'label'    => 'Resume / CV Preview',
            'type'     => 'custom_html',
            'value'    => function($entry) {
                if ($entry->resume_path) {
                    $url = asset('storage/'.$entry->resume_path); 
                    
                    return '
                        <div class="mt-2">
                            <a href="'.$url.'" target="_blank" class="btn btn-sm btn-outline-primary mb-3">
                                <i class="la la-external-link-alt"></i> Open 
                            </a>
                            <br>
                           
                        </div>';
                }
                return '<span class="text-muted">Not Found</span>';
            },
        ]);

        CRUD::column('created_at')->label('Application Time');
    }
}
