<?php
App::uses('Controller', 'Controller');

class AppController extends Controller {

    public $components = array(
        'Session',
        'Auth' => array(
            'loginAction' => array(
                'controller' => 'users',
                'action' => 'login'
            ),
            'loginRedirect' => array(
                'controller' => 'users',
                'action' => 'index'
            ),
            'logoutRedirect' => array(
                'controller' => 'users',
                'action' => 'login'
            ),
            'authError' => 'Você precisa estar logado para acessar esta área.'
        )
    );

    public function beforeFilter() {
     if ($this->request->is('ajax')) {
        $this->layout = 'ajax';
    }
       
        $this->Auth->allow('login', 'logout','ajaxheader','display');
    }
}
