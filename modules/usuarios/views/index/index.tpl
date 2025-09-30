<h2>Usuarios</h2>

{if isset($userListViewModel) && !$userListViewModel->isEmpty()}
    <table>
        <tr>
            <td>ID</td>
            <td>Usuario</td>
            <td>Role</td>
            <td></td>
        </tr>
        {foreach from=$userListViewModel->getUsers() item=user}
            <tr>
                <td>{$user.id}</td>
                <td>{$user.usuario}</td>
                <td>{$user.role}</td>
                <td>
                    <a href="{$_layoutParams.root}usuarios/index/permisos/{$user.id}">Permisos</a>
                </td>
            </tr>
        {/foreach}
    </table>
{/if}