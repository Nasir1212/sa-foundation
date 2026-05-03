<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PastEventRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class PastEventCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        CRUD::setModel(\App\Models\PastEvent::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/past-event');
        CRUD::setEntityNameStrings('past event', 'past events');
    }

    protected function setupListOperation()
    {
        // CRUD::setFromDb(); এটি ব্যবহার না করে ম্যানুয়ালি কলাম ডিফাইন করলে HTML ঠিকমতো কাজ করবে
        
        CRUD::column('title')->label('Event Title');
        CRUD::column('subtitle')->label('Sub Title');
        
        // ডেসক্রিপশন কলামে টাইপ HTML এবং লিমিট সেট করা হয়েছে
        CRUD::column('description')->type('html')->label('Description');
        
        CRUD::column('image')->type('image')->label('Image')->prefix('storage/');
    }

    protected function setupShowOperation()
    {
        // শো পেজেও যেন HTML কোড না দেখিয়ে সরাসরি ডিজাইন দেখায়
        CRUD::column('title');
        CRUD::column('subtitle');
        CRUD::column('description')->type('html');
        CRUD::column('image')->type('image')->prefix('storage/');
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(PastEventRequest::class);

        CRUD::addField([
            'name'  => 'title',
            'label' => 'Event Title',
            'type'  => 'text',
        ]);

        CRUD::addField([
            'name'  => 'subtitle',
            'label' => 'Sub Title',
            'type'  => 'text',
        ]);

        CRUD::addField([
            'name'    => 'description',
            'label'   => 'Description',
            'type'    => 'summernote',
            'escaped'  => false,
            'options' => [
                'toolbar' => [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough', 'superscript', 'subscript']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']],
                ],
            ],
        ]);

        CRUD::addField([
            'label'  => "Event Image",
            'name'   => "image",
            'type'   => 'upload',
            'upload' => true,
            'disk'   => 'public',
        ]);
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }
}