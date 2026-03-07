<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\BadRequestException;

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
            if (!is_numeric($params['year'])) {
                throw new BadRequestException("Invalid year parameter");
            }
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

        $countResult = $connection->execute("SELECT COUNT(*) as total_patents FROM patents")->fetch('assoc');

        $statsResult = $connection->execute("
            SELECT
            AVG(EXTRACT(YEAR FROM publication_date)) AS mean_year,
            PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY EXTRACT(YEAR FROM publication_date)) AS median_year,
            STDDEV(EXTRACT(YEAR FROM publication_date)) AS std_year
            FROM patents
        ")->fetch('assoc');

        $topAssigneesResult = $connection->execute("
            SELECT assignee, COUNT(*) as count 
            FROM patents 
            WHERE assignee IS NOT NULL AND assignee != ''
            GROUP BY assignee 
            ORDER BY count DESC 
            LIMIT 10
        ")->fetchAll('assoc');

        $yearsResult = $connection->execute("
            SELECT EXTRACT(YEAR FROM publication_date) AS year, COUNT(*) as count
            FROM patents
            GROUP BY year
            ORDER BY year
        ")->fetchAll('assoc');

        $summary = [
            'total_patents' => (int)$countResult['total_patents'],
            'mean_year' => $statsResult['mean_year'] ? round((float)$statsResult['mean_year'], 1) : null,
            'median_year' => $statsResult['median_year'] ? round((float)$statsResult['median_year'], 1) : null,
            'std_year' => $statsResult['std_year'] ? round((float)$statsResult['std_year'], 1) : null,
            'patents_per_year' => $yearsResult,
            'top_assignees' => $topAssigneesResult
        ];

        $this->set('summary', $summary);
        $this->viewBuilder()->setOption('serialize', ['summary']);
    }
}
