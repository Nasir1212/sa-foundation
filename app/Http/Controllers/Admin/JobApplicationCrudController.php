<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\JobApplicationRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class JobApplicationCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class JobApplicationCrudController extends CrudController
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
        CRUD::setModel(\App\Models\JobApplication::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/job-application');
        CRUD::setEntityNameStrings('job application', 'job applications');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
   protected function setupListOperation()
{
    $this->crud->addColumn([
        'label' => "Applied For",
        'type' => "select",
        'name' => 'career_id',
        'entity' => 'career',
        'attribute' => "title",
        'model' => "App\Models\Career",
    ]);
    $this->crud->column('name');
    $this->crud->column('email');
    $this->crud->column('phone');
    // $this->crud->column('cv_link')->type('url');
}

    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(JobApplicationRequest::class);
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
                if ($entry->cv_link) {
                    $url = $entry->cv_link; 
                    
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
