<?php
App::uses('AppController', 'Controller');
App::uses('AuthComponent', 'Controller/Component');

/**
 * Users Controller
 *
 * @property User $User
 * @property PaginatorComponent $Paginator
 */
class UsersController extends AppController {

    public $components = array('Paginator');

    public function beforeFilter() {
        parent::beforeFilter();
        $this->Auth->allow('login', 'logout');
    }


    public function index() {
        if ($this->request->is('ajax')) {
            $this->layout = 'ajax';
        }

        $this->paginate = [
            'limit' => 10,
            'order' => ['User.id' => 'asc'],
            'contain' => ['Group']
        ];

        $users = $this->paginate('User'); 
        $this->set(compact('users'));
    }

    
    public function view($id = null) {
        if ($this->request->is('ajax')) {
            $this->layout = 'ajax';
        }

        if (!$this->User->exists($id)) {
            throw new NotFoundException(__('Invalid user'));
        }

        $options = ['conditions' => ['User.' . $this->User->primaryKey => $id]];
        $this->set('user', $this->User->find('first', $options));
    }

   
    public function add() {
        if ($this->request->is('ajax')) {
            $this->layout = 'ajax';
        }

        if ($this->request->is('post')) {
            $this->User->create();
            if (!empty($this->request->data['User']['password'])) {
                $this->request->data['User']['password'] = AuthComponent::password(
                    $this->request->data['User']['password']
                );
            }

            if ($this->User->save($this->request->data)) {
                $this->Session->setFlash(__('The user has been saved.'));
                return $this->redirect(['action' => 'index']);
            } else {
                $this->Session->setFlash(__('The user could not be saved. Please, try again.'));
            }
        }

        $groups = $this->User->Group->find('list');
        $this->set(compact('groups'));
    }

 public function edit($id = null) {
    if ($this->request->is('ajax')) {
        $this->layout = 'ajax';
    }

    if (!$this->User->exists($id)) {
        throw new NotFoundException(__('Invalid user'));
    }

    if ($this->request->is(array('post', 'put'))) {

        if (empty($this->request->data['User']['password'])) {
            unset($this->request->data['User']['password']);
        }

        if ($this->User->save($this->request->data)) {
            $this->Session->setFlash(__('The user has been saved.'), 'flash/default', [], 'success');
            return $this->redirect(['action' => 'index']);
        } else {
            $this->Session->setFlash(__('The user could not be saved. Please, try again.'), 'flash/default', [], 'error');
        }

    } else {
        $options = ['conditions' => ['User.' . $this->User->primaryKey => $id]];
        $this->request->data = $this->User->find('first', $options);


        unset($this->request->data['User']['password']);
    }

    $groups = $this->User->Group->find('list');
    $this->set(compact('groups'));
}


    public function delete($id = null) {
        if (!$this->User->exists($id)) {
            throw new NotFoundException(__('Invalid user'));
        }

        $this->request->allowMethod('post', 'delete');

        if ($this->User->delete($id)) {
            $this->Session->setFlash(__('User successfully deleted.'), 'flash/default', ['class' => 'success']);
        } else {
            $this->Session->setFlash(__('The user could not be deleted. Please, try again.'), 'flash/default', ['class' => 'error']);
        }

        if ($this->request->is('ajax')) {
            $this->layout = 'ajax';
            $this->index();
            $this->render('index');
            return;
        }

        return $this->redirect(['action' => 'index']);
    }

    public function login() {
        if ($this->Auth->user()) {
        return $this->redirect(['action' => 'index']);
    }
        if ($this->request->is('post')) {
            if ($this->Auth->login()) {
                if ($this->request->is('ajax')) {
                    $this->index();
                    $this->layout = 'ajax';
                    $this->render('index');
                    return;
                }

                return $this->redirect($this->Auth->redirectUrl());
            }
            $this->Session->setFlash(__('Usuário ou senha inválidos'));
        }
    }

    public function logout() {
        $this->Auth->logout();

        if ($this->request->is('ajax')) {
            $this->layout = 'ajax';
            $this->render('/Pages/home');
            return;
        }

        return $this->redirect('/');
    }

}
