<?php
App::uses('AppController', 'Controller');

class PostsController extends AppController
{
    public $components = array('Paginator');

    public function index()
    {
        $this->Post->recursive = 0;
        $this->set('posts', $this->Paginator->paginate());
    }

    public function view($id = null)
    {
        if (!$this->Post->exists($id)) {
            throw new NotFoundException(__('Invalid post'));
        }

        $this->set('post', $this->Post->find('first', [
            'conditions' => ['Post.id' => $id]
        ]));
    }

    public function add()
    {
        if ($this->request->is('post')) {
            $this->Post->create();

            if ($this->Post->save($this->request->data)) {

                $this->Session->setFlash(__('The post has been saved.'), 'flash/default', ['class' => 'success']);

                if ($this->request->is('ajax')) {
                    return $this->_renderIndexAjax();
                }

                return $this->redirect(['action' => 'index']);
            }

            $this->Session->setFlash(__('The post could not be saved.'), 'flash/default', ['class' => 'error']);
        }

        $users = $this->Post->User->find('list');
        $this->set(compact('users'));
    }

    public function edit($id = null)
    {
        if (!$this->Post->exists($id)) {
            throw new NotFoundException(__('Invalid post'));
        }

        if ($this->request->is(['post', 'put'])) {

            if ($this->Post->save($this->request->data)) {

                $this->Session->setFlash(__('The post has been saved.'), 'flash/default', ['class' => 'success']);

                if ($this->request->is('ajax')) {
                    return $this->_renderIndexAjax();
                }

                return $this->redirect(['action' => 'index']);
            }

            $this->Session->setFlash(__('The post could not be saved.'), 'flash/default', ['class' => 'error']);
        }

        $this->request->data = $this->Post->findById($id);
        $users = $this->Post->User->find('list');
        $this->set(compact('users'));
    }

      public function delete($id = null)
    {
        if (!$this->Post->exists($id)) {
            throw new NotFoundException(__('Invalid post'));
        }

        $this->request->allowMethod('post');

        if ($this->Post->delete($id)) {
            $this->Session->setFlash(__('The post has been deleted.'), 'flash/default', ['class' => 'success']);
        } else {
            $this->Session->setFlash(__('The post could not be deleted.'), 'flash/default', ['class' => 'error']);
        }

        if ($this->request->is('ajax')) {
            return $this->_renderIndexAjax();
        }

        return $this->redirect(['action' => 'index']);
    }

     protected function _renderIndexAjax()
    {
        $this->layout = 'ajax';
        $this->Post->recursive = 0;
        $posts = $this->Paginator->paginate('Post');
        $this->set(compact('posts'));
        $this->render('index');
    }

    public function beforeFilter()
    {
        parent::beforeFilter();
        $this->Auth->allow('index', 'view');
    }
}
