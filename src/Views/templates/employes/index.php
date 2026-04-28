<div class="sm:flex sm:items-center">
    <div class="sm:flex-auto">
        <h1 class="text-2xl font-semibold text-gray-900">Employés</h1>
        <p class="mt-2 text-sm text-gray-700">Liste des employés, filtrable par département.</p>
    </div>
    <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <a href="/employes/create" class="inline-flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto">
            Ajouter un employé
        </a>
    </div>
</div>

<div class="mt-6 bg-white p-4 shadow rounded-lg mb-6">
    <form action="/employes" method="GET" class="flex items-end gap-4">
        <div>
            <label for="departement_id" class="block text-sm font-medium text-gray-700">Filtrer par département</label>
            <select id="departement_id" name="departement_id" class="mt-1 block w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-base focus:border-indigo-500 focus:outline-none focus:ring-indigo-500 sm:text-sm border">
                <option value="">-- Sélectionnez un département --</option>
                <?php foreach ($departements as $dept): ?>
                    <option value="<?php echo $dept->getId(); ?>" <?php echo $selectedDept == $dept->getId() ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($dept->getNom()); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button type="submit" class="inline-flex items-center justify-center rounded-md border border-transparent bg-gray-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-gray-700">
                Filtrer
            </button>
        </div>
    </form>
</div>

<?php if ($selectedDept): ?>
<div class="mt-8 flex flex-col">
    <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                <table class="min-w-full divide-y divide-gray-300">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">ID</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Nom</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Prénom</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Département</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <?php foreach ($employes as $employe): ?>
                        <tr>
                            <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6"><?php echo htmlspecialchars($employe->getId()); ?></td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500"><?php echo htmlspecialchars($employe->getNom()); ?></td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500"><?php echo htmlspecialchars($employe->getPrenom()); ?></td>
                            <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                <?php echo htmlspecialchars($employe->getDepartement() ? $employe->getDepartement()->getNom() : $employe->getDepartementId()); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($employes)): ?>
                        <tr>
                            <td colspan="4" class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 text-center">Aucun employé trouvé pour ce département.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
    <div class="text-center py-10 bg-white rounded-lg shadow mt-6">
        <p class="text-gray-500">Veuillez sélectionner un département pour afficher ses employés.</p>
    </div>
<?php endif; ?>
