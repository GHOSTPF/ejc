<?php

namespace App\Livewire;

use Livewire\Component;
use Flux\Flux;
use App\Models\Lanchinho as LanchinhoModel;

class Lanchinho extends Component
{
    public $categoria, $valor, $descricao, $tipo = 'entrada';
    public $editingId = null;
    public $totalEntradas, $totalSaidas, $saldo;
    public $filtroTipo = '';
    public $nota;
    public $estoqueItem, $estoqueQtd;
    public $editingNoteId = null;
    public $editingStockId = null;


    protected $rules = [
        'categoria' => 'required',
        'valor' => 'required|numeric',
        'descricao' => 'nullable|string',
        'tipo' => 'required|in:entrada,saida'
    ];

    public function save()
{
    $this->validate();

    // Verifica se está editando
    $isEditing = $this->editingId ? true : false;

    LanchinhoModel::updateOrCreate(
        ['id' => $this->editingId],
        [
            'categoria' => $this->categoria,
            'valor' => $this->valor,
            'descricao' => $this->descricao,
            'tipo' => $this->tipo
        ]
    );

    if ($isEditing) {
        $this->dispatch('toast-update', message: 'Movimentação atualizada!');
        Flux::modal('edit-lanchinho')->close();
    } else {
        $this->dispatch('toast-create', message: 'Movimentação registrada!');
        Flux::modal('create-lanchinho')->close();
    }
    $this->reset(['categoria','valor','descricao','tipo','editingId']);
}


    public function edit($id)
    {
        $item = LanchinhoModel::find($id);

        $this->editingId = $item->id;
        $this->categoria = $item->categoria;
        $this->valor = $item->valor;
        $this->descricao = $item->descricao;
        $this->tipo = $item->tipo;

        
        Flux::modal('edit-lanchinho')->show();
        
    }

    public function delete($id)
    {
        LanchinhoModel::find($id)->delete();
        $this->dispatch('toast-delete', message: 'Movimentação removida!');
    }

    public function addNote()
    {
        \DB::table('lanchinho_notes')->insert([
            'texto' => $this->nota,
            'created_at' => now()
        ]);

        $this->nota = '';

        $this->dispatch('toast-create', message: 'Anotação criada!');
    }

    public function addStock()
    {
        \DB::table('lanchinho_estoque')->insert([
            'item' => $this->estoqueItem,
            'quantidade' => $this->estoqueQtd
        ]);

        $this->estoqueItem = '';
        $this->estoqueQtd = '';

        $this->dispatch('toast-create', message: 'Item cadastrado!');
    }

    public function render()
    {
        $query = LanchinhoModel::query();

        if ($this->filtroTipo) {
            $query->where('tipo', $this->filtroTipo);
        }

        $itens = $query->latest()->get();

        $this->totalEntradas = LanchinhoModel::where('tipo', 'entrada')->sum('valor');
        $this->totalSaidas = LanchinhoModel::where('tipo', 'saida')->sum('valor');
        $this->saldo = $this->totalEntradas - $this->totalSaidas;

        $notes = \DB::table('lanchinho_notes')->latest()->get();
        $estoque = \DB::table('lanchinho_estoque')->latest()->get();

        return view('livewire.lanchinho', compact('itens', 'notes', 'estoque'));
    }
    public function editNote($id)
    {
        $note = \DB::table('lanchinho_notes')->find($id);

        $this->editingNoteId = $id;
        $this->nota = $note->texto;

        Flux::modal('edit-note')->show();
    }

    public function updateNote()
    {
        \DB::table('lanchinho_notes')->where('id', $this->editingNoteId)->update([
            'texto' => $this->nota,
        ]);

        $this->nota = '';
        $this->editingNoteId = null;

         $this->dispatch('toast-update', message: 'Anotação atualizada!');
        Flux::modal('edit-note')->close();
    }

    public function deleteNote($id)
    {
        \DB::table('lanchinho_notes')->where('id', $id)->delete();
        $this->dispatch('toast-delete', message: 'Anotação removida!');
    }

    public function editStock($id)
    {
        $stock = \DB::table('lanchinho_estoque')->find($id);

        $this->editingStockId = $id;
        $this->estoqueItem = $stock->item;
        $this->estoqueQtd = $stock->quantidade;

        Flux::modal('edit-stock')->show();
    }

    public function updateStock()
    {
        \DB::table('lanchinho_estoque')->where('id', $this->editingStockId)->update([
            'item' => $this->estoqueItem,
            'quantidade' => $this->estoqueQtd,
        ]);

        $this->editingStockId = null;
        $this->estoqueItem = '';
        $this->estoqueQtd = '';

        $this->dispatch('toast-update', message: 'Item do estoque atualizado!');
        Flux::modal('edit-stock')->close();
    }

    public function deleteStock($id)
    {
        \DB::table('lanchinho_estoque')->where('id', $id)->delete();
        $this->dispatch('toast-delete', message: 'Item removido!');
    }


}
