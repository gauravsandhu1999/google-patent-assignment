<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Patents Controller
 *
 * @property \App\Model\Table\PatentsTable $Patents
 */
class PatentsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setClassName('Json');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Patents->find();
        $patents = $this->paginate($query);

        $this->set(compact('patents'));
    }

    /**
     * View method
     *
     * @param string|null $id Patent id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $patent = $this->Patents->get($id, contain: []);
        $this->set(compact('patent'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $patent = $this->Patents->newEmptyEntity();
        if ($this->request->is('post')) {
            $patent = $this->Patents->patchEntity($patent, $this->request->getData());
            if ($this->Patents->save($patent)) {
                $this->Flash->success(__('The patent has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The patent could not be saved. Please, try again.'));
        }
        $this->set(compact('patent'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Patent id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $patent = $this->Patents->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $patent = $this->Patents->patchEntity($patent, $this->request->getData());
            if ($this->Patents->save($patent)) {
                $this->Flash->success(__('The patent has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The patent could not be saved. Please, try again.'));
        }
        $this->set(compact('patent'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Patent id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $patent = $this->Patents->get($id);
        if ($this->Patents->delete($patent)) {
            $this->Flash->success(__('The patent has been deleted.'));
        } else {
            $this->Flash->error(__('The patent could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function query() {
        $params = $this->request->getQueryParams();
        $query = $this->fetchTable('Patents')->find();

        if (!empty($params['assignee'])) {
            $query->where(['assignee' => $params['assignee']]);
        }

        if (!empty($params['year'])) {
            $query->where([
                'EXTRACT(YEAR FROM publication_date) =' => $params['year']
            ]);
        }

        $results = $query->limit(20)->toArray();

        $this->set('data', $results);
        $this->viewBuilder()->setOption('serialize', ['data']);
    }

    public function summary() {
        $connection = $this->fetchTable('Patents')->getConnection();

        $result = $connection->execute("
            SELECT
            AVG(EXTRACT(YEAR FROM publication_date)) AS mean_year,
            MIN(EXTRACT(YEAR FROM publication_date)) AS min_year,
            MAX(EXTRACT(YEAR FROM publication_date)) AS max_year
            FROM patents
        ")->fetchAll('assoc');

        $this->set('summary', $result);
        $this->viewBuilder()->setOption('serialize', ['summary']);
    }
}
