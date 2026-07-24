<div class="section">

    <div class="left">
        <?php
        $leftView = $leftView ?? null;

        if ($leftView) {
            require_once __DIR__ . "/../" . $leftView;
        }
        ?>
    </div>

    <div class="right">
        <?php
        $view = $view ?? null;
        require_once __DIR__ . "/../" . $view;
        ?>
    </div>

</div>