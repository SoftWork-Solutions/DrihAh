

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
                attern="^\(?\d{2}\)?\s?\d{4,5}-?\d{4}$"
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

        <button type="submit" class="btn btn-primary">Criar</button>
        <button type="reset" onclick="window.location.href='/clientes'" class="btn btn-danger">Cancelar</button>

    </form>
</div>


<script>
    const tel = document.getElementById('telefone');

    tel.addEventListener('input', (e) => {
        // Mantém somente dígitos
        let digits = e.target.value.replace(/\D/g, '');
        // Limita a 11 dígitos (DDD + número com 9)
        digits = digits.slice(0, 11);

        const ddd = digits.slice(0, 2);
        const rest = digits.slice(2);


        let formatted = '';
        if (digits.length >= 3) {
            // Decide se usa 4 ou 5 no bloco do meio
            const meioLen = rest.length > 8 ? 5 : 4; // 11 dígitos -> 5, 10 dígitos -> 4
            const meio = rest.slice(0, meioLen);
            const fim = rest.slice(meioLen);

            formatted = `(${ddd}) ${meio}${fim ? '-' + fim : ''}`;
        } else if (digits.length > 0) {
            // Só DDD ainda
            formatted = `(${ddd}`;
        }

        e.target.value = formatted;
    });
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SoftWorkSolutions\resources\views/clientes/create.blade.php ENDPATH**/ ?>