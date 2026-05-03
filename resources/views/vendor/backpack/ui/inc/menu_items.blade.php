{{-- This file is used for menu items by any Backpack v6 theme --}}
<li class="nav-item">
    <a class="nav-link" href="{{ backpack_url('dashboard') }}">
     <i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}
    </a>
</li>

<x-backpack::menu-item title="Users" icon="la la-question" :link="backpack_url('user')" />
<x-backpack::menu-item title="Contacts" icon="la la-question" :link="backpack_url('contact')" />
<x-backpack::menu-item title="Student infos" icon="la la-question" :link="backpack_url('student-info')" />
<x-backpack::menu-item title="Volunteers" icon="la la-question" :link="backpack_url('volunteer')" />
<x-backpack::menu-item title="Careers" icon="la la-question" :link="backpack_url('career')" />
<x-backpack::menu-item title="Job applications" icon="la la-question" :link="backpack_url('job-application')" />
<x-backpack::menu-item title="Events" icon="la la-question" :link="backpack_url('event')" />
<x-backpack::menu-item title="Past events" icon="la la-question" :link="backpack_url('past-event')" />
<x-backpack::menu-item title="Open applications" icon="la la-question" :link="backpack_url('open-application')" />