<?php

include "conn.php";



?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./src/style.css">
    <title>SQL & PHP Shop</title>
</head>

<body>

    <main class="max-w-[1200px] mx-auto py-10 px-50">
        <header>
            <h1 class="text-3xl font-serif font-bold">
                Backend Projects
            </h1>

            <!-- Navigation Toggle -->
            <div class="lg:hidden py-6 text-center">
                <button type="button" class="py-2 px-3 inline-flex justify-center items-center gap-x-2 text-start bg-gray-800 border border-gray-800 text-white text-sm font-medium rounded-lg shadow-2xs align-middle hover:bg-gray-950 focus:outline-hidden focus:bg-gray-900 dark:bg-white dark:text-neutral-800 dark:hover:bg-neutral-200 dark:focus:bg-neutral-200" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-sidebar-content-push-to-mini-sidebar" aria-label="Toggle navigation" data-hs-overlay="#hs-sidebar-content-push-to-mini-sidebar">
                    Open
                </button>
            </div>
            <!-- End Navigation Toggle -->


        </header>

        <!-- Sidebar -->
        <?php include("./sidebar.php") ?>
        <!-- End Sidebar -->

        <!-- <h2 class="text-2xl font-serif font-bold">Create Products</h2> -->

        <!--Start Area Calculate  -->
        <section class="bg-gray-100 my-6 p-10 rounded-lg">
            <ol class="flex items-center whitespace-nowrap mb-5">
                <li class="inline-flex items-center">
                    <a class="flex items-center text-sm text-gray-500 hover:text-blue-600 focus:outline-hidden focus:text-blue-600 dark:text-neutral-500 dark:hover:text-blue-500 dark:focus:text-blue-500" href="#">
                        Home
                    </a>
                    <svg class="shrink-0 mx-2 size-4 text-gray-400 dark:text-neutral-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6"></path>
                    </svg>
                </li>

                <li class="inline-flex capitalize items-center text-sm font-semibold text-gray-800 truncate dark:text-neutral-200" aria-current="page">
                    bath list
                </li>
            </ol>

            <hr class="border-black my-4">

            <div class="flex justify-start">
                <a href="./bath_create.php" type="submit" name="calc_btn" class=" py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700  focus:bg-blue-700 focus:outline-hidden capitalize disabled:opacity-50 disabled:pointer-events-none">
                    open batch
                </a>
            </div>


            <!-- Start Table -->
            <div class="flex flex-col">
                <div class="-m-1.5 overflow-x-auto">
                    <div class="p-1.5 min-w-full inline-block align-middle">
                        <div class="overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                                <thead>
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">#</th>
                                        <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Batch Name</th>
                                        <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Courses</th>
                                        <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Start Date</th>
                                        <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Time</th>
                                        <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Register</th>
                                        <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Student Limit</th>
                                        <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Created At</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">Action</th>

                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">

                                    <?php //while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                                    ?>
                                    <?php

                                    //sql statement
                                    $sql = "SELECT *,batches.id as batch_id FROM batches LEFT JOIN courses on batches.course_id=courses.id";
                                    //run query
                                    $query = mysqli_query($conn, $sql);
                                    //     print_r(mysqli_fetch_assoc($query));
                                    // die();
                                    while ($row = mysqli_fetch_assoc($query)):
                                    ?>

                                     


                                        <tr class="hover:bg-gray-100 dark:hover:bg-neutral-700">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200"><?= $row["batch_id"] ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200"><?= $row["name"] ?></td>
                                            <td title="<?= $row["title"] ?>" class="px-6 py-4 whitespace-nowrap text-end text-sm text-gray-800 dark:text-neutral-200"><?= $row["short"] ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm text-gray-800 dark:text-neutral-200">
                                                <?= date("d M Y", strtotime($row["start_date"])) ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm text-gray-800 dark:text-neutral-200">
                                                <?= date("g A", strtotime($row["start_time"])) ?>
                                                <?= date("g A", strtotime($row["end_time"])) ?>

                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm text-gray-800 dark:text-neutral-200">
                                                <?php if ($row["is_register_open"]): ?>
                                                    <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-teal-100 text-teal-800 dark:bg-teal-800/30 dark:text-teal-500">Open</span>
                                                <?php else : ?>
                                                    <span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-800/30 dark:text-red-500">Close</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm text-gray-800 dark:text-neutral-200"><?= $row["student_limit"] ?></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm text-gray-800 dark:text-neutral-200">
                                                <?= date("d M Y", strtotime($row["created_at"])) ?>
                                                <br>
                                                <?= date("h: m A", strtotime($row["created_at"])) ?>

                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">

                                                <div class="inline-flex rounded-lg shadow-2xs">


                                                    <a type="button" class="py-3 px-4 inline-flex items-center gap-x-2 -ms-px first:rounded-s-lg first:ms-0 last:rounded-e-lg text-sm font-medium focus:z-10 border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800" href="./bath_edit.php?row_id=<?= $row["batch_id"] ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                        </svg>

                                                    </a>

                                                    <a type="button" class=" py-3 px-4 inline-flex items-center gap-x-2 -ms-px first:rounded-s-lg first:ms-0 last:rounded-e-lg text-sm font-medium focus:z-10 border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800" onclick="return confirm('Are You sure to delete <?= $row['name'] ?>??')" href="./bath_delete.php?row_id=<?= $row["batch_id"] ?>">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 stroke-red-700">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                        </svg>

                                                    </a>

                                                </div>
                                            </td>

                                        </tr>

                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- End Table -->
        </section>
        <!-- End Area Calculate -->






    </main>
    <script src="./node_modules/preline/dist/preline.js"></script>
</body>

</html>