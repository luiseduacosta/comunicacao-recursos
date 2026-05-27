<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Ssindicais Controller
 *
 * @property \App\Model\Table\SsindicaisTable $Ssindicais
 */
class SsindicaisController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Ssindicais->find();

        // 1. Text search
        $search = $this->request->getQuery('q');
        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Secao_sindical LIKE' => '%' . $search . '%',
                    'Secao_sindical_extenso LIKE' => '%' . $search . '%',
                    'Observacoes LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        // 2. Region filter
        $regional = $this->request->getQuery('regional');
        if (!empty($regional)) {
            $query->where(['Regional' => $regional]);
        }

        // 3. State filter
        $estado = $this->request->getQuery('estado');
        if (!empty($estado)) {
            $query->where(['Estado' => $estado]);
        }

        // 4. Sector filter
        $setor = $this->request->getQuery('setor');
        if (!empty($setor)) {
            $query->where(['Setor' => $setor]);
        }

        // 5. Default sorting by Section Name ASC
        if (!$this->request->getQuery('sort')) {
            $query->order(['Secao_sindical' => 'ASC']);
        }

        // 6. CSV Export Mode
        if ($this->request->getQuery('export') === 'csv') {
            return $this->exportCsv($query->all());
        }

        // 7. Pagination
        $ssindicais = $this->paginate($query, [
            'limit' => 15,
        ]);

        // Get filter options dynamically from data for the dropdowns
        $regionals = $this->Ssindicais->find()
            ->select(['Regional'])
            ->distinct(['Regional'])
            ->where(['Regional IS NOT' => null, 'Regional !=' => ''])
            ->order(['Regional' => 'ASC'])
            ->all()
            ->extract('Regional')
            ->toArray();

        $estados = $this->Ssindicais->find()
            ->select(['Estado'])
            ->distinct(['Estado'])
            ->where(['Estado IS NOT' => null, 'Estado !=' => ''])
            ->order(['Estado' => 'ASC'])
            ->all()
            ->extract('Estado')
            ->toArray();

        $setores = $this->Ssindicais->find()
            ->select(['Setor'])
            ->distinct(['Setor'])
            ->where(['Setor IS NOT' => null, 'Setor !=' => ''])
            ->order(['Setor' => 'ASC'])
            ->all()
            ->extract('Setor')
            ->toArray();

        $this->set(compact('ssindicais', 'regionals', 'estados', 'setores', 'search', 'regional', 'estado', 'setor'));
    }

    /**
     * Export dynamic CSV method
     *
     * @param iterable $data Dataset
     * @return \Cake\Http\Response
     */
    protected function exportCsv($data)
    {
        $this->autoRender = false;
        $response = $this->response->withType('csv')
            ->withHeader('Content-Disposition', 'attachment; filename="secoes_sindicais_' . date('Y-m-d') . '.csv"');

        $stream = fopen('php://temp', 'r+');
        // Add UTF-8 BOM for Excel compatibility
        fprintf($stream, chr(0xEF).chr(0xBB).chr(0xBF));

        // Header columns
        fputcsv($stream, [
            'ID', 'Sigla', 'Nome Extenso', 'Estado', 'Regional', 'Setor', 'Website', 'Facebook', 'YouTube', 'Observações'
        ], ';');

        foreach ($data as $row) {
            fputcsv($stream, [
                $row->Id,
                $row->Secao_sindical,
                $row->Secao_sindical_extenso,
                $row->Estado,
                $row->Regional,
                $row->Setor,
                $row->Site,
                $row->Facebook,
                $row->Youtube,
                $row->Observacoes
            ], ';');
        }

        rewind($stream);
        $csvContent = stream_get_contents($stream);
        fclose($stream);

        return $response->withStringBody($csvContent);
    }

    /**
     * View method
     *
     * @param string|null $id Ssindicai id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $ssindicai = $this->Ssindicais->get($id, contain: ['Historicos']);
        $this->set(compact('ssindicai'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $ssindicai = $this->Ssindicais->newEmptyEntity();
        if ($this->request->is('post')) {
            $ssindicai = $this->Ssindicais->patchEntity($ssindicai, $this->request->getData());
            if ($this->Ssindicais->save($ssindicai)) {
                $this->Flash->success(__('The ssindicai has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The ssindicai could not be saved. Please, try again.'));
        }
        $this->set(compact('ssindicai'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Ssindicai id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $ssindicai = $this->Ssindicais->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $ssindicai = $this->Ssindicais->patchEntity($ssindicai, $this->request->getData());
            if ($this->Ssindicais->save($ssindicai)) {
                $this->Flash->success(__('The ssindicai has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The ssindicai could not be saved. Please, try again.'));
        }
        $this->set(compact('ssindicai'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Ssindicai id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $ssindicai = $this->Ssindicais->get($id);
        if ($this->Ssindicais->delete($ssindicai)) {
            $this->Flash->success(__('The ssindicai has been deleted.'));
        } else {
            $this->Flash->error(__('The ssindicai could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
