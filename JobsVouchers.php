<?php

namespace Apps\Tms\Packages\Jobs\Vouchers;

use System\Base\BasePackage;

class JobsVouchers extends BasePackage
{
    //protected $modelToUse = ::class;

    protected $packageName = 'jobsvouchers';

    public $jobsvouchers;

    public function init()
    {
        //Note: If you want to use init function, you need to run parent::init as well.
        //It is used by the use app database feature of the app.
        //if you remove the init() function from this class, it is also fine.
        parent::init();

        return $this;
    }

    public function getJobsVouchersById($id)
    {
        $jobsvouchers = $this->getById($id);

        if ($jobsvouchers) {
            //
            $this->addResponse('Success');

            return;
        }

        $this->addResponse('Error', 1);
    }

    public function addJobsVouchers($data)
    {
        //
    }

    public function updateJobsVouchers($data)
    {
        $jobsvouchers = $this->getById($id);

        if ($jobsvouchers) {
            //
            $this->addResponse('Success');

            return;
        }

        $this->addResponse('Error', 1);
    }

    public function removeJobsVouchers($data)
    {
        $jobsvouchers = $this->getById($id);

        if ($jobsvouchers) {
            //
            $this->addResponse('Success');

            return;
        }

        $this->addResponse('Error', 1);
    }
}