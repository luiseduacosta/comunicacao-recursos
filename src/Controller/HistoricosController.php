<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Historicos Controller
 *
 * @property \App\Model\Table\HistoricosTable $Historicos
 */
class HistoricosController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Historicos->find()
            ->contain(['Ssindicals']);
        $historicos = $this->paginate($query);

        $this->set(compact('historicos'));
    }

    /**
     * View method
     *
     * @param string|null $id Historico id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $historico = $this->Historicos->get($id, contain: ['Ssindicals']);
        $this->set(compact('historico'));
    }

    /**
     * Add method
     *
     * @param string|null $ssindical_id Pre-selected Ssindicai Id
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add($ssindical_id = null)
    {
        $historico = $this->Historicos->newEmptyEntity();
        if ($ssindical_id) {
            $historico->ssindical_id = (int)$ssindical_id;
        }

        if ($this->request->is('post')) {
            $historico = $this->Historicos->patchEntity($historico, $this->request->getData());
            if ($this->Historicos->save($historico)) {
                $this->Flash->success(__('O histórico foi salvo com sucesso.'));

                if ($this->request->getData('redirect_to_ssindicai')) {
                    return $this->redirect(['controller' => 'Ssindicais', 'action' => 'view', $historico->ssindical_id]);
                }
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Não foi possível salvar o histórico. Por favor, tente novamente.'));
        }
        $ssindicals = $this->Historicos->Ssindicals->find('list', [
            'keyField' => 'Id',
            'valueField' => 'Secao_sindical',
            'order' => ['Secao_sindical' => 'ASC']
        ])->all();
        $this->set(compact('historico', 'ssindicals', 'ssindical_id'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Historico id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $historico = $this->Historicos->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $historico = $this->Historicos->patchEntity($historico, $this->request->getData());
            if ($this->Historicos->save($historico)) {
                $this->Flash->success(__('O histórico foi salvo com sucesso.'));

                if ($this->request->getData('redirect_to_ssindicai')) {
                    return $this->redirect(['controller' => 'Ssindicais', 'action' => 'view', $historico->ssindical_id]);
                }
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Não foi possível salvar o histórico. Por favor, tente novamente.'));
        }
        $ssindicals = $this->Historicos->Ssindicals->find('list', [
            'keyField' => 'Id',
            'valueField' => 'Secao_sindical',
            'order' => ['Secao_sindical' => 'ASC']
        ])->all();
        $this->set(compact('historico', 'ssindicals'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Historico id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $historico = $this->Historicos->get($id);
        $ssindicalId = $historico->ssindical_id;
        if ($this->Historicos->delete($historico)) {
            $this->Flash->success(__('O histórico foi excluído com sucesso.'));
        } else {
            $this->Flash->error(__('Não foi possível excluir o histórico. Por favor, tente novamente.'));
        }

        $ref = $this->request->getQuery('redirect_to_ssindicai');
        if ($ref) {
            return $this->redirect(['controller' => 'Ssindicais', 'action' => 'view', $ssindicalId]);
        }
        return $this->redirect(['action' => 'index']);
    }
}
