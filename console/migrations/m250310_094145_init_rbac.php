<?php

use yii\db\Migration;

class m250310_094145_init_rbac extends Migration
{

    public function safeUp()
    {
        $auth = yii::$app->authManager;
        // creating individual permissions and move them on creating the roles and assgiments betwwen users and roles
        // the way you create a permissions that up to your needs
        // admin and testmonials admin roles
        // create a single permissions to have full access to the testmonials section
        // first one will be the permissions to grant full access to the testmonials section
        $manageTestmonials= $auth->createPermission('manageTestmonials');
        $manageTestmonials->description = 'Manage all Testmonials (Full access)';
        $auth->add($manageTestmonials);

        $manageProject = $auth->createPermission('manageProjects');
        $manageProject->description = 'Manage all Projects (Full access)';
        $auth->add($manageProject);

        $manageBlog = $auth->createPermission('manageBlog');
        $manageBlog->description = 'Manage all Blog (Full access)';
        $auth->add($manageBlog);

        $viewProject = $auth->createPermission('viewProject');
        $viewProject->description = 'Project action View';
        $auth->add($viewProject);

        // create our two roles testmonials manager and admin
        $testmonialManager= $auth->createRole('testmonialManager');
        //now add the testimonial manager role to our auth manager component
        $auth->add($testmonialManager);

        //let's assign the permissions to this testimonial manager rule ,you're going to use the add child method of our auth manager component
        // first parent (roles) then the permissions
        $auth->addChild($testmonialManager, $manageTestmonials);
        //this for view project (just access to view project)
        $auth->addChild($testmonialManager, $viewProject);

        // admin roles

        $admin = $auth->createRole('admin');
        $auth->add($admin);
        $auth->addChild($admin, $manageTestmonials);
        $auth->addChild($admin, $manageProject);
        $auth->addChild($admin, $manageBlog);

        $auth->assign($admin,1);










    }


    public function safeDown()
    {
        $auth = yii::$app->authManager;
        // remove all authorization item
        $auth->removeAll();
    }


}
