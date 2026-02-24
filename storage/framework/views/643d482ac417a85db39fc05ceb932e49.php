

<?php $__env->startSection('title', 'Criar Cliente'); ?>


<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.erros', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="container mt-5 pt-5">
    <h1 class="mb-4"> <?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Criar Cliente', 'rota' => 'clientes'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>
    <form action="/clientes" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control <?php echo e($errors->has('nome') ? 'is-invalid' : ''); ?>" id="nome" name="nome" placeholder="Digite o nome do Cliente" required>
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
            <label for="telefone" class="form-label">Telefone</label>
            <input id="telefone"
                name="telefone"
                class="form-control <?php echo e($errors->has('telefone') ? 'is-invalid' : ''); ?>"
                type="tel"
                inputmode="numeric" maxlength="15" placeholder="(00) 00000-0000"
                pattern="^\(?\d{2}\)?\s?\d{4,5}-?\d{4}$"
                title="Digite um telefone com DDD, ex.: (11) 98765-4321 ou (11) 1234-5678"
                required>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['telefone'];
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
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" rows="3" maxlength="255" placeholder="Descreva um pouco sobre o Cliente (opional)"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="/clientes" class="btn btn-danger">Cancelar</a>

    </form>
</div>


<script>
    const tel = document.getElementById('telefone');

    const formatarTelefone = (valor) => {
        let digits = (valor || '').replace(/\D/g, '').slice(0, 11);

        const ddd = digits.slice(0, 2);
        const rest = digits.slice(2);

        if (digits.length >= 3) {
            const meioLen = rest.length > 8 ? 5 : 4;
            const meio = rest.slice(0, meioLen);
            const fim = rest.slice(meioLen);

            return `(${ddd}) ${meio}${fim ? '-' + fim : ''}`;
        }

        if (digits.length > 0) {
            return `(${ddd}`;
        }

        return '';
    };

    tel.addEventListener('input', (e) => {
        e.target.value = formatarTelefone(e.target.value);
    });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SoftWorkSolutions\v0.2\DrihAh\resources\views/clientes/create.blade.php ENDPATH**/ ?>