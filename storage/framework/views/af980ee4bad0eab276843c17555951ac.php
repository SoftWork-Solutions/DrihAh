

<?php $__env->startSection('title', 'Editar Cliente'); ?>

<?php $__env->startSection('content'); ?>

<div class="container mt-5 pt-5">
    <h1 class="mb-4"> <?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Editar Cliente', 'rota' => 'clientes'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>
    <form action="/clientes/<?php echo e($cliente->id); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('POST'); ?>
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control <?php echo e($errors->has('nome') ? 'is-invalid' : ''); ?>" id="nome" name="nome" value="<?php echo e($cliente->nome); ?>" placeholder="Digite o nome do Cliente" required>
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
                value="<?php echo e($cliente->telefone); ?>"
                required>
        </div>

        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" rows="3" placeholder="Descreva um pouco sobre o Cliente (opional)"><?php echo e($cliente->descricao); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Atualizar</button>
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
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SoftWorkSolutions\resources\views/clientes/edit.blade.php ENDPATH**/ ?>