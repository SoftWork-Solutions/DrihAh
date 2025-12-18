

<?php $__env->startSection('title', 'Editar Serviço'); ?>

<?php $__env->startSection('content'); ?>

<div class="container mt-5 pt-5">
    <h1 class="mb-4"> <?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Editar Serviço', 'rota' => 'servicos.index'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>

    <form action="/servicos/<?php echo e($servico->id); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('POST'); ?>
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control <?php echo e($errors->has('nome') ? 'is-invalid' : ''); ?>" id="nome" name="nome" value="<?php echo e($servico->nome); ?>" placeholder="Digite o nome do Serviço" required>
        </div>

        <div class="mb-3">
            <label for="preco" class="form-label">Preço</label>
            <input id="preco" name="preco" class="form-control <?php echo e($errors->has('preco') ? 'is-invalid' : ''); ?>" type="text" inputmode="numeric" value="<?php echo e($servico->preco); ?>" placeholder="R$ 0,00" required>

        </div>

        <div class="mb-3">
            <label for="tempo_estimado" class="form-label">Tempo estimado (dias) </label>
            <input type="number" class="form-control <?php echo e($errors->has('tempo_estimado') ? 'is-invalid' : ''); ?>" id="tempo_estimado" name="tempo_estimado" min="0" value="<?php echo e($servico->tempo_estimado); ?>" placeholder="Digite a duração média (opcional)">
        </div>

        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" rows="3" placeholder="Descreva um pouco sobre o serviço (opional)"><?php echo e($servico->descricao); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Atualizar</button>
        <button type="reset" onclick="window.location.href='/servicos'" class="btn btn-danger">Cancelar</button>
    </form>
    

</div>


<script>
    const input = document.getElementById('preco');
    const fmt = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });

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
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SoftWorkSolutions\resources\views/servicos/edit.blade.php ENDPATH**/ ?>