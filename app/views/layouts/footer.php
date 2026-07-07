<?php $role = is_logged_in() ? get_user_role() : null; ?>
<?php if(!$role): ?>
    </main>
<?php else: ?>
        </main>
    </div> <!-- end app-main -->
</div> <!-- end app-layout -->
<?php endif; ?>
</body>
</html>
