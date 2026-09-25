<?php namespace Ha5il\IndigoInk;

use System\Classes\PluginBase;
use Ha5il\IndigoInk\Models\Contact;
use Backend\Facades\BackendAuth;

class Plugin extends PluginBase
{
    public function registerReportWidgets()
    {
        return [
            'Ha5il\IndigoInk\ReportWidgets\Counts' => [
                'label'   => 'DB Stats',
                'context' => 'dashboard',
                'permissions' => [
                    'ha5il.indigo-ink.access_counts_widget',
                ],
            ]
        ];
    }

    public function registerNavigation()
    {
        $navigation = parent::registerNavigation();

        if(BackendAuth::getUser()->hasPermission('ha5il.indigo-ink.manage_contacts')) {
            $navigation['indigo-ink-contacts']['counter'] = Contact::count();
            $navigation['indigo-ink-contacts']['counterLabel'] = 'Total Enquiries';
        }
        
        return $navigation;
    }
}
