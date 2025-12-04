<div>
    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Lanchinho') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Monte as finanças da sua equipe') }}</flux:subheading>
        <flux:separator variant="subtle" />

        <!-- Cards de totais -->
        <div class="flex justify-between items-center w-full mt-4">
            <flux:modal.trigger name="create-lanchinho">
                <flux:button class="mt-2">Nova Movimentação</flux:button>
            </flux:modal.trigger>

            <div class="flex gap-4">
                <flux:button disabled class="mt-2">Entradas: R$ {{ number_format($totalEntradas, 2, ',', '.') }}</flux:button>
                <flux:button disabled class="mt-2">Saídas: R$ {{ number_format($totalSaidas, 2, ',', '.') }}</flux:button>
                <flux:button disabled class="mt-2">Saldo: R$ {{ number_format($saldo, 2, ',', '.') }}</flux:button>
            </div>
        </div>

        <!-- Filtro -->
        <div class="mt-4">
            <flux:select label="Filtrar por tipo" wire:model="filtroTipo">
                <option value="">Todos</option>
                <option value="entrada">Entrada</option>
                <option value="saida">Saída</option>
            </flux:select>
        </div>

        <!-- Modal Criar -->
        <flux:modal name="create-lanchinho" class="md:w-96">
            <form wire:submit.prevent="save" class="space-y-6">
                <div>
                    <flux:heading size="lg">Registrar Movimentação</flux:heading>
                    <flux:text class="mt-2">Entrada ou saída de dinheiro.</flux:text>
                </div>

                <flux:input label="Categoria" wire:model="categoria" />

                <flux:select label="Tipo" wire:model="tipo">
                    <option value="entrada">Entrada</option>
                    <option value="saida">Saída</option>
                </flux:select>

                <flux:input label="Valor" wire:model.live="valor" id="valor" />
                <flux:input label="Descrição" wire:model="descricao" />

                <div class="flex">
                    <flux:spacer />
                    <flux:button type="submit" variant="primary">Salvar</flux:button>
                </div>
            </form>
        </flux:modal>

        <!-- Modal Editar Entradas -->
        <flux:modal name="edit-lanchinho" class="md:w-96">
            <form wire:submit.prevent="save" class="space-y-6">
                <div>
                    <flux:heading size="lg">Editar Movimentação</flux:heading>
                    <flux:text class="mt-2">Altere os dados do registro.</flux:text>
                </div>
                <flux:input label="Categoria" wire:model="categoria" />
                <flux:select label="Tipo" wire:model="tipo">
                    <option value="entrada">Entrada</option>
                    <option value="saida">Saída</option>
                </flux:select>
                <flux:input label="Valor" wire:model.live="valor" id="valor" />
                <flux:input label="Descrição" wire:model="descricao" />
                <div class="flex">
                    <flux:spacer />
                    <flux:button type="submit" variant="primary">Salvar</flux:button>
                </div>
            </form>
        </flux:modal>

        <!-- Modal Editar Anotacoes -->
        <flux:modal name="edit-note" class="md:w-96">
            <form wire:submit.prevent="updateNote" class="space-y-6">
                <div>
                    <flux:heading size="lg">Editar Anotação</flux:heading>
                </div>

                <flux:input label="Texto" wire:model="nota" />

                <div class="flex">
                    <flux:spacer />
                    <flux:button type="submit" variant="primary">Salvar</flux:button>
                </div>
            </form>
        </flux:modal>

        <!-- Modal Editar Estoque -->
        <flux:modal name="edit-stock" class="md:w-96">
            <form wire:submit.prevent="updateStock" class="space-y-6">
                <div>
                    <flux:heading size="lg">Editar Item do Estoque</flux:heading>
                </div>

                <flux:input label="Item" wire:model="estoqueItem" />
                <flux:input label="Quantidade" type="number" wire:model="estoqueQtd" />

                <div class="flex">
                    <flux:spacer />
                    <flux:button type="submit" variant="primary">Salvar</flux:button>
                </div>
            </form>
        </flux:modal>

        <!-- Tabela -->
        <div style="margin-top: 10px; position: relative; overflow-x: auto; background: #0f1115; border: 1px solid #1c1f26; border-radius: 8px; box-shadow: 0 0 4px rgba(0,0,0,0.3);">
            <table style="width: 100%; font-size: 14px; text-align: left; color: #e5e7eb; border-collapse: collapse;">
                <thead style="background: #3a3d43; border-bottom: 1px solid #1c1f26;">
                    <tr>
                        <th style="padding: 12px 24px; font-weight: 500;">Tipo</th>
                        <th style="padding: 12px 24px; font-weight: 500;">Categoria</th>
                        <th style="padding: 12px 24px; font-weight: 500;">Valor</th>
                        <th style="padding: 12px 24px; font-weight: 500;">Descrição</th>
                        <th style="padding: 12px 24px; font-weight: 500;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($itens as $item)
                        <tr style="background: #1a1d23; border-bottom: 1px solid #1c1f26;">
                            <td style="padding: 16px 24px; text-transform: capitalize;">{{ $item->tipo }}</td>
                            <td style="padding: 16px 24px;">{{ $item->categoria }}</td>
                            <td style="padding: 16px 24px;">R$ {{ number_format($item->valor, 2, ',', '.') }}</td>
                            <td style="padding: 16px 24px;">{{ $item->descricao }}</td>
                            <td style="padding: 16px 24px; white-space: nowrap;">
                                <flux:button icon="pen" variant="ghost" wire:click="edit({{ $item->id }})"></flux:button>
                                <flux:button icon="trash" variant="ghost" wire:click="delete({{ $item->id }})"></flux:button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <flux:separator class="my-8 " />
        <flux:heading class="mt-4" size="lg">Anotações da Equipe</flux:heading>

        <flux:input label="" placeholder="Adicionar anotação" wire:model="nota" />
        <flux:button class="mt-2" wire:click="addNote">Salvar anotação</flux:button>

        <div style="margin-top: 10px; overflow: hidden; background: #0f1115; border: 1px solid #1c1f26; border-radius: 8px;">
            <div style="background:#3a3d43; padding:12px 24px; font-weight:500; color:#e5e7eb;">
                Anotação
            </div>

            <ul style="list-style:none; margin:0; padding:0;">
                @foreach($notes as $n)
                    <li style="padding:12px 24px; background:#1a1d23; border-bottom:1px solid #1c1f26; color:#e5e7eb; display:flex; justify-content:space-between; align-items:center;">
                        <span>{{ $n->texto }}</span>
                        <span style="white-space:nowrap;">
                            <flux:button icon="pen" variant="ghost" wire:click="editNote({{ $n->id }})"></flux:button>
                            <flux:button icon="trash" variant="ghost" wire:click="deleteNote({{ $n->id }})"></flux:button>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>


        <!-- Estoque -->
        <flux:separator class="my-8" />
        <flux:heading size="lg" class="mt-4">Estoque</flux:heading>

        <div class="flex gap-4 mt-2">
            <flux:input label="Item - Desc." wire:model="estoqueItem" />
            <flux:input label="Qtd" type="number" wire:model="estoqueQtd" />
        </div>

        <flux:button class="mt-2" wire:click="addStock">Adicionar ao estoque</flux:button>

        <div style="margin-top: 10px; position: relative; overflow-x: auto; background: #0f1115; border: 1px solid #1c1f26; border-radius: 8px;">
            <table style="width: 100%; font-size: 14px; text-align: left; color: #e5e7eb; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="padding: 12px 24px; font-weight: 500;">Item - Desc.</th>
                        <th style="padding: 12px 24px; font-weight: 500;">Quantidade</th>
                        <th style="padding: 12px 24px; font-weight: 500;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($estoque as $e)
                        <tr style="background: #1a1d23; border-bottom: 1px solid #1c1f26;">
                            <td style="padding: 16px 24px;">{{ $e->item }}</td>
                            <td style="padding: 16px 24px;">{{ $e->quantidade }}</td>
                            <td style="padding: 16px 24px; white-space:nowrap;">
                                <flux:button icon="pen" variant="ghost" wire:click="editStock({{ $e->id }})"></flux:button>
                                <flux:button icon="trash" variant="ghost" wire:click="deleteStock({{ $e->id }})"></flux:button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('valor');

        if (!input) return;

        input.addEventListener('input', function () {
            let v = input.value;
            v = v.replace(/\D/g, "");
            const valor = (v / 100).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
            input.value = valor;
            const numericValue = (v / 100).toFixed(2);
            Livewire.find(input.closest('[wire\\:id]').getAttribute('wire:id')).set('valor', numericValue);
        });
    });
    document.addEventListener("livewire:init", () => {
        function showToast(text, color) {
            const msg = document.createElement("div");
            msg.textContent = text;

            msg.style.position = "fixed";
            msg.style.top = "20px";
            msg.style.right = "20px";
            msg.style.padding = "12px 18px";
            msg.style.background = color;
            msg.style.color = "#fff";
            msg.style.borderRadius = "6px";
            msg.style.boxShadow = "0 3px 6px rgba(0,0,0,0.2)";
            msg.style.zIndex = "99999";
            msg.style.fontSize = "15px";
            msg.style.opacity = "0";
            msg.style.transition = "opacity .4s";

            document.body.appendChild(msg);

            setTimeout(() => msg.style.opacity = "1", 50);

            setTimeout(() => {
                msg.style.opacity = "0";
                setTimeout(() => msg.remove(), 400);
            }, 6000); // <-- 6 segundos
        }

        Livewire.on("toast-create", (data) => {
            showToast(data.message, "#22c55e");
        });

        Livewire.on("toast-delete", (data) => {
            showToast(data.message, "#ef4444");
        });

        Livewire.on("toast-update", (data) => {
            showToast(data.message, "#3b82f6"); // azul
        });
    });
    </script>
</div>
