

<?php $__env->startSection('title', 'Criar Serviço'); ?>


<?php $__env->startSection('cabecalho'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.erros', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="container mt-5 pt-5">
    <h1 class="mb-4"> <?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Criar Serviço', 'rota' => 'servicos.index'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>
    <form action="/servicos" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control <?php echo e($errors->has('nome') ? 'is-invalid' : ''); ?>" id="nome" name="nome" placeholder="Digite o nome do Serviço" required>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['nome'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="preco" class="form-label">Preço</label>
            <input id="preco" name="preco" class="form-control <?php echo e($errors->has('preco') ? 'is-invalid' : ''); ?>" type="text"
                inputmode="numeric" placeholder="R$ 0,00" required>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['preco'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="tempo_estimado" class="form-label">Tempo estimado (dias) </label>
            <input type="number" class="form-control <?php echo e($errors->has('tempo_estimado') ? 'is-invalid' : ''); ?>" id="tempo_estimado"
                name="tempo_estimado" min="0" placeholder="Digite a duração média (opcional)">
        </div>

        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" rows="3" placeholder="Descreva um pouco sobre o serviço (opional)"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="/servicos" class="btn btn-danger">Cancelar</a>

    </form>
</div>


<script>
    const input = document.getElementById('preco');
    const fmt = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });

    const parseMoney = (value) => {
        const clean = String(value || '').replace(/[^\d,.-]/g, '');

        if (!clean) {
            return 0;
        }

        if (clean.includes(',') && clean.includes('.')) {
            if (clean.lastIndexOf(',') > clean.lastIndexOf('.')) {
                return Number(clean.replace(/\./g, '').replace(',', '.')) || 0;
            }

            return Number(clean.replace(/,/g, '')) || 0;
        }

        if (clean.includes(',')) {
            return Number(clean.replace(/\./g, '').replace(',', '.')) || 0;
        }

        return Number(clean) || 0;
    };

    input.addEventListener('input', (e) => {
        // Mantém somente dígitos
        let digits = e.target.value.replace(/\D/g, '');
        // Limite opcional (até 12 dígitos -> R$ trilhões, ajuste conforme necessidade)
        digits = digits.slice(0, 12);

        if (!digits) {
            e.target.value = '';
            return;
        }

        // Interpreta como centavos
        const number = Number(digits) / 100;
        e.target.value = fmt.format(number);
    });

    if (input.value) {
        input.value = fmt.format(parseMoney(input.value));
    }

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SoftWorkSolutions\v0.2\DrihAh\resources\views/servicos/create.blade.php ENDPATH**/ ?>