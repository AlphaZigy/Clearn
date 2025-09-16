<x-guest-layout>
    <style>
        label {
      display: block;
      margin-bottom: 10px;
    }
    
    input[type="text"],
    input[type="number"] {
      width: 100%;
      padding: 8px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
      margin-bottom: 10px;
    }
    
    textarea {
      width: 100%;
      padding: 8px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
      margin-bottom: 10px;
    }
    
    input[type="submit"] {
      background-color: #4CAF50;
      color: white;
      padding: 5px 15px;
      font-size: 16px;
      border: none;
      border-radius: 3em;
      cursor: pointer;
    }
    
    input[type="submit"]:hover {
      background-color: #06fc12;
    }
    </style>

    <img class="h-16 m-auto" src="/images/zou_logo.png" alt="logo">
    <h2 class='text-2xl font-semibold text-blue-900 w-full mt-4 mb-8' style='text-align: center;'>Welcome to CLearn</h2>
    
    <form method="POST" action="/submitGoals">
        @csrf

    <div class='flex my-2'>
    <x-input-label for="current-level" :value="__('Current Proficiency Level')" />
    <select id="current-level" name="current-level" required style="margin-left:1em; border-radius: 4em">
      <option value="beginner">Beginner</option>
      <option value="intermediate">Intermediate</option>
      <option value="advanced">Advanced</option>
    </select>
    </div><br>

    <div class="block my-4">
        <label for="objectives">Course Objectives:</label>
        <div class="flex">
            <input class="mb-2"  type="checkbox" id="data-types" name="objectives[]" value="data-types">
            <label class="mx-2" for="data-types">Understanding C Language</label>
        </div>
    
        <div class="flex">
            <input class="mb-2" type="checkbox" id="loops-conditionals" name="objectives[]" value="loops-conditionals">
            <label class="mx-2" for="loops-conditionals">Mastering Loops and Conditionals</label>
        </div>
    
        <div class="flex">
            <input class="mb-2" type="checkbox" id="file-handling" name="objectives[]" value="file-handling">
            <label class="mx-2" for="file-handling">Learning File Handling</label>
        </div>

        <div class="flex">
            <input class="mb-2" type="checkbox" id="functions" name="objectives[]" value="functions">
            <label class="mx-2" for="functions">Mastering C functions</label>
        </div>

        <div class="flex">
            <input class="mb-2" type="checkbox" id="arrays_structures_strings" name="objectives[]" value="arrays_structures_strings">
            <label class="mx-2" for="arrays_structures_strings">Mastering C Arrays, Structures and strings</label>
        </div>

        <div class="flex">
            <input class="mb-2" type="checkbox" id="data_types" name="objectives[]" value="data_types">
            <label class="mx-2" for="data_types">Learning C Data Types</label>
        </div>
    </div>

    <div class="block my-2">
        <label for="study-time">Preferred Study Time (hours per day):</label>
        <input style="margin-left:1em; border-radius: 0.5em" type="number" id="study-time" name="study-time" required>
    </div>

    <div class="flex my-4">
        <label for="notification-time">Preferred Starting Time:</label>
        <input style="margin-left:1em; border-radius: 4em" type="time" id="notification-time" name="notification-time" required>
    </div>

    <div class="flex my-2">
    <label for="start-date">Course Start Date:</label>
    <input style="margin-left:1em; border-radius: 4em" type="date" id="start-date" name="start-date" min="<?php echo date('Y-m-d'); ?>" required>
    </div>

    <div class="block justify-items-center my-5 float-right">
        <input class='bg-blue-700' type="submit" name="signup" value="Submit">
    </div>
    </form>
</x-guest-layout>
