from datetime import datetime
from app_run.app import db


class Explore(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    tags=db.Column(db.Text)
    post_id=db.Column(db.Integer)
    post_image=db.Column(db.Text)
    res_image=db.Column(db.Text)
    post_title=db.Column(db.Text)
    post_head=db.Column(db.Text)
    post_content=db.Column(db.Text)
    post_display_content=db.Column(db.Text)
    paper_link=db.Column(db.Text)
    category=db.Column(db.Text)
    page=db.Column(db.Text)
    router_link=db.Column(db.Text)
    post_desig=db.Column(db.Text)
    blurb_tags=db.Column(db.Text)
    image_type=db.Column(db.Text)
    status = db.Column(db.Text)

class SubMenu(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    page=db.Column(db.Text)
    subtabs=db.Column(db.Text)
    subtabroute=db.Column(db.Text)
    priority=db.Column(db.Integer)

class Team(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    image = db.Column(db.Text)
    name = db.Column(db.Text)
    designation = db.Column(db.Text)
    description = db.Column(db.Text)
    social = db.Column(db.Text)
    social_type = db.Column(db.Text)
    previous = db.Column(db.Text)
    next_link = db.Column(db.Text)
    priority = db.Column(db.Integer)


class MythBust(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    image = db.Column(db.Text)
    title = db.Column(db.Text)
    description = db.Column(db.Text)
    link = db.Column(db.Text)
    myth_source = db.Column(db.Text)
    order_id = db.Column(db.Integer)

class CreativeMedia(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    image = db.Column(db.Text)
    title = db.Column(db.Text)
    description = db.Column(db.Text)
    long_description = db.Column(db.Text)
    order_id = db.Column(db.Integer)

class Page(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    page = db.Column(db.Text)
    image = db.Column(db.Text)
    head = db.Column(db.Text)
    sub_head = db.Column(db.Text)
    sub_head_content = db.Column(db.Text)
    page_content = db.Column(db.Text)
    right_content = db.Column(db.Text)
    right_head = db.Column(db.Text)
    right_link = db.Column(db.Text)
    second_content = db.Column(db.Text)
    content_image = db.Column(db.Text)
    cont_img_description = db.Column(db.Text)
    left_content = db.Column(db.Text)
    left_head = db.Column(db.Text)
    left_link = db.Column(db.Text)
    page_id = db.Column(db.Text)


class News(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    news_date = db.Column(db.Text)
    title = db.Column(db.Text)
    content = db.Column(db.Text)
    link = db.Column(db.Text)
    image = db.Column(db.Text)
    status = db.Column(db.Text)
    
class Events(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    event_type = db.Column(db.Text)
    title = db.Column(db.Text)
    location1 = db.Column(db.Text)
    location2 = db.Column(db.Text)
    location3 = db.Column(db.Text)
    content = db.Column(db.Text)
    link = db.Column(db.Text)
    image = db.Column(db.Text)
    status = db.Column(db.Text)

class AdminUsers(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    user_name = db.Column(db.Text)
    password = db.Column(db.Text)
    
class Funders(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    order_id = db.Column(db.Integer)
    logo_name = db.Column(db.Text)
    path = db.Column(db.Text)
    link_address = db.Column(db.Text)
    width = db.Column(db.Integer)

class OurworkCountry(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    country_name = db.Column(db.Text)
    page = db.Column(db.Text)
    short_desc = db.Column(db.Text)
    image = db.Column(db.Text)
    heading = db.Column(db.Text)
    description = db.Column(db.Text)
    related_link = db.Column(db.Text)
    related_text = db.Column(db.Text)
    related_heading = db.Column(db.Text)
    heading = db.Column(db.Text)
    subtabs = db.Column(db.Text)
    content1 = db.Column(db.Text)
    image1 = db.Column(db.Text)
    content2 = db.Column(db.Text)
    image2 = db.Column(db.Text)
    tab_right_content = db.Column(db.Text)
    more_content = db.Column(db.Text)
    bottom_content = db.Column(db.Text)


class CountryDetails(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    country_id = db.Column(db.Integer, unique=True)
    country_name = db.Column(db.Text)
    country_image = db.Column(db.Text)
    parent_link = db.Column(db.Text)
    country_desc = db.Column(db.Text)
    comp_profile_head = db.Column(db.Text)
    comp_profile_desc = db.Column(db.Text)
    country_lable = db.Column(db.Text)
    related_country1 = db.Column(db.Text)
    related_country2 = db.Column(db.Text)
    related_image1 = db.Column(db.Text)
    related_image2 = db.Column(db.Text)

class Quiz(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    question = db.Column(db.Text)
    options = db.Column(db.Text)
    option_images = db.Column(db.Text)
    answer = db.Column(db.Text)
    explanation = db.Column(db.Text)
    order_id = db.Column(db.Integer)

