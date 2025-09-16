<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="/css/allcss.css">
    <title>Document</title>
</head>
<body>
    <div style="display: flex; justify-content:center" class="p-12">
        <form action="{{route('srl.indroduction.post')}}" method="GET" class="container cont">
            <h2 class='text-2xl font-semibold text-blue-900 w-full p-16' >
                <b>Welcome to the Self-Regulated Learning System!</b><br>

                <p>
                    Self-regulated learning (SRL) is the ability to control and direct your own learning process. This includes setting goals, planning your learning, monitoring your progress, and making adjustments as needed.
                </p><br>
                
                <p>SRL can help you to:</p>
                <ul style="list-style-type: disc">
                    <li>Learn more effectively and efficiently</li>
                    <li>Become a more independent learner</li>
                    <li>Develop important skills such as time management, goal setting, and problem solving</li>
                </ul><br>
                
                <p>
                    This system provides a variety of tools and resources to help you learn more about SRL and develop your own self-regulated learning skills. 
                    These include:
                </p>
                <ul style="list-style-type: disc">
                    <li>Goal setting tools: Help you set SMART goals for your learning.</li>
                    <li>Progress tracking tools: Help you track your progress towards your goals.</li>
                    <li>Reflection tools: Help you reflect on your learning and make adjustments as needed.</li>
                    <li>Learning resources: Provide you with access to a variety of learning materials.</li>
                </ul>
            </h2>
            <div style="justify-content: center; width: 100%; display: flex;">
                <input type="submit" class="inline-block bg-green-700 rounded-full px-10 py-2 text-sm font-semibold text-white mr-2 mb-2" style="align-self: center; font-size: 20px" value="Next">
            </div>
            
        </form>
    </div>


</body>
</html>