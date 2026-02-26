<script type="text/javascript">
    $(document).ready(function () {
        // Handle "Select All" checkbox
        $('#select-all').change(function () {
            $('.select-item').prop('checked', $(this).is(':checked'));
            updateSelectedCount();
            toggleBulkActionButton();
        });

        // Handle individual checkbox change
        $('.select-item').change(function () {
            updateSelectedCount();
            toggleBulkActionButton();
        });

        // Handle individual checkbox change
        $('.select-item').change(function () {
            updateSelectedCount();
        });

        // Update the number of selected items
        function updateSelectedCount() {
            var count = $('.select-item:checked').length;
            $('#selected-count').text(count + ' registros selecionados');
        }

        // Handle "Move to group" action
        $('#move-to-group').click(function (e) {
            e.preventDefault();
            $('#move-to-group-modal').modal('show');
        });

        // Handle "Move" button click in the modal
        $('#move-to-group-confirm').click(function () {
            var selectedIds = getSelectedIds();
            var selectedGroupId = $('input[name="group"]:checked').val();

            // Make an AJAX call to assign the selected items to the selected group
            $.ajax({
                url: '/contacts/contacts/assigntogroup/' + selectedIds.join(',') +
                    "?group_id=" + selectedGroupId,
                type: 'GET',
                success: function (result) {
                    // Handle success here
                    console.log('Successfully assigned:', result);

                    // Close the modal
                    $('#move-to-group-modal').modal('hide');

                    js.notify(result.message, 'success');

                    // Refresh the page after 4 seconds
                    setTimeout(function () {
                        location.reload();
                    }, 4000);
                },
                error: function (xhr, status, error) {
                    // Handle error here
                    console.log('Error:', error);
                    js.notify(error, 'error');
                }
            });
        });

        // Handle "Remove from group" action
        $('#remove-from-group').click(function (e) {
            e.preventDefault();
            $('#remove-from-group-modal').modal('show');
        });

        // Handle "Remove" button click in the modal
        $('#remove-from-group-confirm').click(function () {
            var selectedIds = getSelectedIds();
            var selectedGroupId = $('input[name="groupremove"]:checked').val();

            // Make an AJAX call to remove the selected items from the selected groups
            $.ajax({
                url: '/contacts/contacts/removefromgroup/' + selectedIds.join(',') +
                    "?group_id=" + selectedGroupId,
                type: 'GET',
                success: function (result) {
                    // Handle success here
                    console.log('Successfully removed:', result);

                    // Close the modal
                    $('#remove-from-group-modal').modal('hide');

                    js.notify(result.message, 'success');

                    // Refresh the page after 4 seconds
                    setTimeout(function () {
                        location.reload();
                    }, 4000);
                },
                error: function (xhr, status, error) {
                    // Handle error here
                    console.log('Error:', error);
                    js.notify(error, 'error');
                }
            });
        });

        // Handle "Delete selected" action
        $('#delete-selected').click(function (e) {
            e.preventDefault();
            var selectedIds = getSelectedIds();

            // Now you have all selected IDs in the `selectedIds` array
            // Add your code here to delete the selected items
            if (confirm('Delete selected items\nAre you sure you would like to do this?')) {
                // User confirmed deletion
                // Now you have all selected IDs in the `selectedIds` array
                // Add your code here to delete the selected items
                console.log('Delete selected:', selectedIds);

                $.ajax({
                    url: '/contacts/contacts/bulkremove/' + selectedIds.join(','),
                    type: 'GET',
                    success: function (result) {
                        // Handle success here
                        js.notify(result.message, 'success');

                        // Refresh the page after 4 seconds
                        setTimeout(function () {
                            location.reload();
                        }, 3000);
                    },
                    error: function (xhr, status, error) {
                        // Handle error here
                        console.log('Error:', error);
                        js.notify(error, 'error');
                    }
                });


            }
        });

        $('#tags-atribute').change(function (e) {
            e.preventDefault();
            var selectedIds = getSelectedIds();
            var tag = $(this).val();
            var tagName = $("#tags-atribute option:selected").text();

            if (!tag) {
                Swal.fire("Ops!", "Selecione uma etiqueta antes de continuar.", "warning");
                return;
            }

            Swal.fire({
                title: 'Você tem certeza?',
                text: "Atribuir a etiqueta \"" + tagName + "\" aos contatos selecionados?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sim, atribuir!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/contacts/contacts/assignTag/' + selectedIds.join(',') +
                            '/' + tag,
                        type: 'GET',
                        success: function (result) {
                            Swal.fire({
                                title: 'Sucesso!',
                                text: result
                                .message, 
                                icon: 'success',
                                confirmButtonText: 'Ok'
                            }).then(() => {
                                window.location.href = result.redirect;
                            });
                        },
                        error: function (xhr, status, error) {
                            Swal.fire("Erro!",
                                "Não foi possível atribuir a etiqueta.", "error"
                                )
                                .then(() => {
                                window.location.href = result.redirect;
                            });
                        }
                    });
                }
            });
        });

        $('#tags-remove').change(function (e) {
            e.preventDefault();
            var selectedIds = getSelectedIds();
            var tag = $(this).val();
            var tagName = $("#tags-atribute option:selected").text();

            if (!tag) {
                Swal.fire("Ops!", "Selecione uma etiqueta antes de continuar.", "warning");
                return;
            }

            Swal.fire({
                title: ' você tem certeza?',
                text: "Remover a etiqueta \"" + tagName + "\" aos contatos selecionados?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sim, remover!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/contacts/contacts/removeTag/' + selectedIds.join(',') +
                            '/' + tag,
                        type: 'GET',
                        success: function (result) {
                            Swal.fire({
                                title: 'Sucesso!',
                                text: result
                                .message, 
                                icon: 'success',
                                confirmButtonText: 'Ok'
                            }).then(() => {
                                window.location.href = result.redirect;
                            });
                        },
                        error: function (xhr, status, error) {
                            Swal.fire("Erro!",
                                "Não foi possível remover a etiqueta.", "error"
                                )
                                .then(() => {
                                window.location.href = result.redirect;
                            });
                        }
                    });
                }
            });
        });

        $(document).on('click', '#follow-up-toggle, #follow-up-toggle-off', function() {
            var selectedIds = getSelectedIds();
            if (!selectedIds.length) {
                Swal.fire("Ops!", "Selecione ao menos um contato.", "warning");
                return;
            }

            var isLigado = $(this).attr('id') === 'follow-up-toggle';
            var stateText = isLigado ? "ativar" : "desativar";

            Swal.fire({
                title: 'Você tem certeza?',
                text: "Deseja " + stateText + " o Follow Up para os contatos selecionados?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sim',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // URL usando a nova rota
                    var url = '/contacts/contacts/active-deactive-followup/' + selectedIds.join(',') + '?state=' + (isLigado ? 1 : 0);

                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function(result) {
                            Swal.fire({ title: 'Sucesso!', text: result.message, icon: 'success' })
                                .then(() => location.reload());

                            // Atualiza visual do botão
                            if (isLigado) {
                                $('#follow-up-toggle').addClass('active btn-primary').removeClass('btn-outline-primary');
                                $('#follow-up-toggle-off').removeClass('active btn-secondary').addClass('btn-outline-secondary');
                            } else {
                                $('#follow-up-toggle-off').addClass('active btn-secondary').removeClass('btn-outline-secondary');
                                $('#follow-up-toggle').removeClass('active btn-primary').addClass('btn-outline-secondary');
                            }
                        },
                        error: function() {
                            Swal.fire("Erro!", "Não foi possível atualizar o Follow Up.", "error");
                        }
                    });
                }
            });
        });

        $(document).on('click', '#assigned-user-group label', function() {
            var selectedIds = getSelectedIds();
            if (!selectedIds.length) {
                Swal.fire("Ops!", "Selecione ao menos um contato.", "warning");
                return;
            }

            var input = $(this).find('input[name="assigned_user"]');
            var userId = input.val() || null; // valor null para IA
            var userName = input.val() ? $(this).text().trim() : 'IA';

            Swal.fire({
                title: 'Você tem certeza?',
                text: 'Atribuir o usuário "' + userName + '" aos contatos selecionados?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sim, atribuir!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/contacts/contacts/assignUser/' + selectedIds.join(',') + '/' + (userId ?? 'null'),
                        type: 'GET',
                        success: function(result) {
                            Swal.fire({ title: 'Sucesso!', text: result.message, icon: 'success' })
                                .then(() => location.reload());
                        },
                        
                        error: function() {
                            Swal.fire("Erro!", "Não foi possível atribuir o usuário.", "error");
                        }
                    });
                }
            });
        });

        // Show or hide bulk action button
        function toggleBulkActionButton() {
            if ($('.select-item:checked').length > 0) {
                $('#bulk-action-button').show();
            } else {
                $('#bulk-action-button').hide();
            }
        }

        // Get IDs of all selected items
        function getSelectedIds() {
            return $('.select-item:checked').map(function () {
                return $(this).val();
            }).get();
        }

        $('.open-info-modal').click(function () {
            // Definindo os valores do modal

            var origem = $(this).data('origem');
            var status = $(this).data('status');
            var colorStatus = $(this).data('colorStatus');
            var qualifiction = $(this).data('qualifiction');
            var kanban = $(this).data('kanban');
            var updated = $(this).data('updated');
            var created = $(this).data('created');

            $('.modalContactId').text($(this).data('id'));
            $('.modalContactName').text($(this).data('name'));
            $('.modalContactPhone').text($(this).data('phone'));
            $('.modalContactScore').text(score);
            $('.modalContactOrigem').text(origem);
            $('.modalContactQualification').text(qualifiction);
            $('.modalContactKanban').text(kanban);
            $('.modalContactCreated').text(created);
            $('.modalContactUpdate').text(updated);
            $('.modalContactStatus').text(status);

            $('.status').addClass(colorStatus).removeClass('text-primary');

            var score = $(this).data('score');
            var status = ''; // Variável para armazenar o status do lead

            // Atribuindo o valor do score
            $('.modalContactScore').text(score);

            // Condicional para determinar o status baseado no score
            if (score >= 90) {
                status = 'QUENTE, com alta probabilidade de conversão';
                $('.lead-status').addClass('text-success').removeClass('text-primary');
            } else if (score >= 70) {
                status = 'MORNO, com média probabilidade de conversão';
                $('.lead-status').addClass('text-warning').removeClass('text-primary');
            } else {
                status = 'FRIO, com baixa probabilidade de conversão';
                $('.lead-status').addClass('text-danger').removeClass('text-primary');
            }

            // Atualizando o status do lead
            $('.lead-status').text(status);

            var comportamentos = $(this).data('comportamento');
            console.log(comportamentos);

            var timeline = $('.modalContactTimeline');
            timeline.empty();

            if (comportamentos && comportamentos.length > 0) {
                comportamentos.forEach(function (item) {
                    var icon =
                        '<i class="bi bi-chat-left text-warning"></i>';

                    var bg = item.deleted ? 'bg-danger-subtle text-danger' :
                        'bg-success text-success';

                    var html = `
            <div class="mb-5 position-relative">
                <span style="top: 0; left: -40; width: 40px; height: 40px;" class="position-absolute top-0 start-0 translate-middle ${bg} rounded-circle d-flex align-items-center justify-content-center" >
                    ${icon}
                </span>
                <div class="ml-5">
                    <h4 class="fw-semibold mb-1">${item.name}</h4>
                    <p class="text-muted small mb-1">
                        ${item.deleted ? 'Removido em' : 'Adicionado em'} ${item.created_at ?? ''}
                    </p>
                </div>
            </div>
            `;

                    timeline.append(html);
                });
            } else {
                timeline.append('<div class="text-muted">Nenhuma atividade registrada</div>');
            }

        });

    });

    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.btn-delete-contact');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const url = this.getAttribute('data-url');

                Swal.fire({
                    title: 'Tem certeza?',
                    text: "Você não poderá reverter isso!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sim, deletar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });
    });

    function openInfoModal(id) {
        let btn = document.getElementById('open-info-modal-' + id);
        btn.click();
    }
    

</script>
