<?php
function getSkillContent($skill) { return <<<HTML
<h2>$skill Skill Guide</h2>
<p>
    The thieving skill is used for a number of different activities. The main uses of the thieving skill are pickpocketing, lock picking, trap disarming, and stealing from market stalls.
    <h3>Pickpocketing</h3>
    It is possible to steal from various npcs in the game, it is not possible to steal from other players. To start off with you can only steal from men, later on you can steal from farmers, warriors, guards and more. To pickpocket an npc right click on it and select the pickpocket option. There is a chance that the npc you are stealing from will notice and will attack you. As your thieving skill increases, you will get noticed less often.
    <!-- an image named pickpocking.gif goes here. If ever found <img src="img/skillguides/thieving/pickpocket.gif"> -->
    <br><br>  
    <h3>Levels required to pick the pockets of various npcs</h3>
    <table class="table" width="175">
        <tr>
            <th>Character</th>
            <th>Level required</th>
            <th>XP</th>
        </tr>
        <tr>
            <td>Man</td>
            <td>0</td>
            <td>8</td>
        </tr>
        <tr>
            <td>Farmer</td>
            <td>10</td>
            <td>14.5</td>
        </tr>
        <tr>
            <td>Warrior</td>
            <td>25</td>
            <td>26</td>
        </tr>
        <tr>
            <td>Guard</td>
            <td>40</td>
            <td>46.8</td>
        </tr>
        <tr>
            <td>Knight</td>
            <td>55</td>
            <td>84.3</td>
        </tr>
        <tr>
            <td>Paladin</td>
            <td>70</td>
            <td>151.8</td>
        </tr>
        <tr>
            <td>Hero</td>
            <td>80</td>
            <td>273.3</td>
        </tr>
    </table>
    <br>
    <h3>Lockpicking</h3>
    <!-- an image named picklock.gif goes here. Don't forget to colspan="2" all previous parts to add a division here -->
    Certain doors in the game can only be opened by picking their locks. To pick the lock on a door right click on it and select the picklock option.
    <br><br>
    A low level thief will only be able to pick the locks on 1 or 2 doors, as your thieving level increases you will be a able to get into a greater variety of new areas.
    <br><br>
    Players can get lockpicks as a random reward from pickpocketing Rogues.
    <br><br>
    <h3>Thieving levels needed to be able to lockpick the various doors.</h3>
    <table class="table">
        <tr>
            <th>Door</th>
            <th>Level required</th>
            <th>XP</th>
            <th>Lockpick required?</th>
        </tr>
        <tr>
            <td>Wilderness Axe Hut</td>
            <td>23</td>
            <td>25</td>
            <td>Yes</td>
        </tr>
        <tr>
            <td>Ardy Sewer Gate</td>
            <td>31</td>
            <td>25</td>
            <td>No</td>
        </tr>
        <tr>
            <td>Pirates' Hideout</td>
            <td>39</td>
            <td>35</td>
            <td>Yes</td>
        </tr>
        <tr>
            <td>East Ardy Chaos Druid's House</td>
            <td>46</td>
            <td>37.5</td>
            <td>Yes</td>
        </tr>
    </table>
    <br>
    <h3>Trap disarming</h3>
    Certain objects in the game such as chests have traps on them. If you don't disarm a trap on an item, you could receive damage or other penalties when trying to use it. If there is a trap to disarm you will find an option to disarm the trap when you right click on the item. If you are a high enough thieving level you will then be able to disarm the trap. Remember traps will become re-enabled again later.
    <br><br>
    <h3>Thieving levels needed to be able to steal from the various chests.</h3>
    <table class="table">
        <tr>
            <th>Chest</th>
            <th>Level required</th>
            <th>XP</th>
            <th>Location(s)</th>
        </tr>
        <tr>
            <td>10 Coin chest</td>
            <td>1</td>
            <td>7.8</td>
            <td>East Ardougne<br>Magic Axe Hut<br>Pirates' Hideout</td>
        </tr>
        <tr>
            <td>Nature rune chest</td>
            <td>28</td>
            <td>25</td>
            <td>East Ardougne<br>Pirates' Hideout</td>
        </tr>
        <tr>
            <td>50 Coin chest</td>
            <td>43</td>
            <td>125</td>
            <td>Ardougne<br>Pirates' Hideout</td>
        </tr>
        <tr>
            <td>Steel arrowtips chest</td>
            <td>47</td>
            <td>150</td>
            <td>Hemenster</td>
        </tr>
        <tr>
            <td>Blood rune chest</td>
            <td>59</td>
            <td>250</td>
            <td>Chaos Druid Tower</td>
        </tr>
        <tr>
            <td>Ardougne castle chest</td>
            <td>72</td>
            <td>500</td>
            <td>Ardougne Castle</td>
        </tr>
    </table>
    <br>
    <h3>Stealing from market stalls</h3>
    You can use your thieving skill to take goods from the various market stalls in Ardougne. To steal from a market stall right click on it and select the "steal from" option. If you are a high enough level your character will attempt to steal something from it. Certain characters will try to stop you stealing from market stalls, so wait until these npcs do not have a line of sight to you or are otherwise distracted/dead.
    <!-- Enable if stealmarket.gif is ever found
    <img src="img/skillguides/thieving/stealmarket.gif">
    -->
    <br><br>
    <h3>Thieving levels needed to be able to steal from the various market stalls.</h3>
    <table class="table" width="210">
        <tr>
            <th>Stall</th>
            <th>Level required</th>
            <th>XP</th>
        </tr>
        <tr>
            <td>Cake stall</td>
            <td>5</td>
            <td>16</td>
        </tr>
        <tr>
            <td>Tea stall</td>
            <td>5</td>
            <td>16</td>
        </tr>
        <tr>
            <td>Silk stall</td>
            <td>20</td>
            <td>24</td>
        </tr>
        <tr>
            <td>Fur stall</td>
            <td>35</td>
            <td>36</td>
        </tr>
        <tr>
            <td>Fur stall (Rellekka)</td>
            <td>35</td>
            <td>36</td>
        </tr>
        <tr>
            <td>Fish stall (Rellekka)</td>
            <td>42</td>
            <td>42</td>
        </tr>
        <tr>
            <td>Silver stall</td>
            <td>50</td>
            <td>54</td>
        </tr>
        <tr>
            <td>Spices stall</td>
            <td>65</td>
            <td>81.3</td>
        </tr>
        <tr>
            <td>Gems stall</td>
            <td>75</td>
            <td>16</td>
        </tr>
    </table>
</p>
HTML; }