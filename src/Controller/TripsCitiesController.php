<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * TripsCities Controller
 *
 * @property \App\Model\Table\TripsCitiesTable $TripsCities
 */
class TripsCitiesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->TripsCities->find()
            ->contain(['Cities', 'Trips']);
        $tripsCities = $this->paginate($query);

        $this->set(compact('tripsCities'));
    }

    /**
     * View method
     *
     * @param string|null $id Trips City id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $tripsCity = $this->TripsCities->get($id, contain: ['Cities', 'Trips']);
        $this->set(compact('tripsCity'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $tripsCity = $this->TripsCities->newEmptyEntity();
        if ($this->request->is('post')) {
            $tripsCity = $this->TripsCities->patchEntity($tripsCity, $this->request->getData());
            if ($this->TripsCities->save($tripsCity)) {
                $this->Flash->success(__('The trips city has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The trips city could not be saved. Please, try again.'));
        }
        $cities = $this->TripsCities->Cities->find('list', limit: 200)->all();
        $trips = $this->TripsCities->Trips->find('list', limit: 200)->all();
        $this->set(compact('tripsCity', 'cities', 'trips'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Trips City id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $tripsCity = $this->TripsCities->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $tripsCity = $this->TripsCities->patchEntity($tripsCity, $this->request->getData());
            if ($this->TripsCities->save($tripsCity)) {
                $this->Flash->success(__('The trips city has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The trips city could not be saved. Please, try again.'));
        }
        $cities = $this->TripsCities->Cities->find('list', limit: 200)->all();
        $trips = $this->TripsCities->Trips->find('list', limit: 200)->all();
        $this->set(compact('tripsCity', 'cities', 'trips'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Trips City id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $tripsCity = $this->TripsCities->get($id);
        if ($this->TripsCities->delete($tripsCity)) {
            $this->Flash->success(__('The trips city has been deleted.'));
        } else {
            $this->Flash->error(__('The trips city could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
